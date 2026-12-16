<?php

namespace Tests\Feature;

use App\Helpers\VatsimRating;
use App\Models\User;
use GuzzleHttp\Promise\PromiseInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Sleep;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class UpdateMemberDataTest extends TestCase
{
    use RefreshDatabase;

    private const BASE = 'https://handover.test';

    protected function setUp(): void
    {
        parent::setUp();

        config(['oauth.base' => self::BASE]);
        $this->freezeSecond();
        Sleep::fake();
    }

    private function userWithExpiredToken(): User
    {
        $user = User::factory()->create(['rating' => 1, 'rating_short' => 'OBS', 'rating_long' => 'Observer']);
        $user->forceFill([
            'access_token' => 'old-access',
            'refresh_token' => 'old-refresh',
            'token_expires' => now()->subHour()->timestamp,
        ])->save();

        return $user;
    }

    /**
     * @return array{access_token: string, refresh_token: string, expires_in: int}
     */
    private function tokenResponse(): array
    {
        return ['access_token' => 'new-access', 'refresh_token' => 'new-refresh', 'expires_in' => 3600];
    }

    /**
     * @return array{data: array{cid: int, personal: array<string, string>, vatsim: array<string, array<string, int|string>>}}
     */
    private function userResponse(User $user): array
    {
        return ['data' => [
            'cid' => $user->id,
            'personal' => ['email' => $user->email, 'name_first' => $user->first_name, 'name_last' => $user->last_name],
            'vatsim' => [
                'rating' => ['id' => 2, 'short' => 'S1', 'long' => 'Tower Trainee'],
                'region' => ['id' => 'EMEA'],
                'division' => ['id' => 'EUD'],
                'subdivision' => ['id' => 'SCA'],
            ],
        ]];
    }

    private function rateLimited(int $retryAfter = 42): PromiseInterface
    {
        return Http::response(['message' => 'Too Many Attempts.'], 429, ['Retry-After' => $retryAfter]);
    }

    #[Test]
    public function it_waits_out_retry_after_and_then_syncs_the_member(): void
    {
        $user = $this->userWithExpiredToken();

        Http::fake([
            self::BASE . '/oauth/token' => Http::sequence()
                ->pushResponse($this->rateLimited(42))
                ->push($this->tokenResponse()),
            self::BASE . '/api/user' => Http::response($this->userResponse($user)),
        ]);

        $this->artisan('update:member:data')->assertSuccessful();

        Sleep::assertSleptTimes(1);
        Sleep::assertSequence([Sleep::for(42000)->milliseconds()]);

        $user->refresh();
        $this->assertSame('new-access', $user->access_token);
        $this->assertSame('new-refresh', $user->refresh_token);
        $this->assertSame(now()->addSeconds(3600)->timestamp, (int) $user->token_expires);
        $this->assertSame(VatsimRating::S1, $user->rating);
        $this->assertSame('S1', $user->rating_short);
    }

    #[Test]
    public function it_waits_out_retry_after_when_fetching_the_member(): void
    {
        $user = $this->userWithExpiredToken();

        Http::fake([
            self::BASE . '/oauth/token' => Http::response($this->tokenResponse()),
            self::BASE . '/api/user' => Http::sequence()
                ->pushResponse($this->rateLimited(5))
                ->push($this->userResponse($user)),
        ]);

        $this->artisan('update:member:data')->assertSuccessful();

        Sleep::assertSequence([Sleep::for(5000)->milliseconds()]);
        $this->assertSame('S1', $user->refresh()->rating_short);
    }

    #[Test]
    public function it_clears_tokens_when_the_refresh_token_is_rejected(): void
    {
        $user = $this->userWithExpiredToken();

        Http::fake([
            self::BASE . '/oauth/token' => Http::response(['error' => 'invalid_grant', 'message' => 'The refresh token is invalid.'], 400),
        ]);

        $this->artisan('update:member:data')->assertSuccessful();

        $user->refresh();
        $this->assertNull($user->access_token);
        $this->assertNull($user->refresh_token);
        $this->assertNull($user->token_expires);
        Http::assertSentCount(1);
    }

    #[Test]
    public function it_keeps_tokens_a_login_stored_while_the_old_refresh_token_was_rejected(): void
    {
        $user = $this->userWithExpiredToken();

        Http::fake([
            self::BASE . '/oauth/token' => function () use ($user) {
                User::whereKey($user->id)->update(['access_token' => 'login-access', 'refresh_token' => 'login-refresh']);

                return Http::response(['error' => 'invalid_grant'], 400);
            },
        ]);

        $this->artisan('update:member:data')->assertSuccessful();

        $user->refresh();
        $this->assertSame('login-access', $user->access_token);
        $this->assertSame('login-refresh', $user->refresh_token);
    }

    #[Test]
    public function it_keeps_tokens_when_still_rate_limited_after_retries(): void
    {
        $user = $this->userWithExpiredToken();

        Http::fake([self::BASE . '/oauth/token' => $this->rateLimited()]);

        $this->artisan('update:member:data')->assertSuccessful();

        $this->assertKeepsOldTokens($user);
        Http::assertSentCount(4);
    }

    #[Test]
    public function it_caps_a_long_retry_after(): void
    {
        $this->userWithExpiredToken();

        Http::fake([self::BASE . '/oauth/token' => $this->rateLimited(3600)]);

        $this->artisan('update:member:data')->assertSuccessful();

        Sleep::assertSequence(array_fill(0, 3, Sleep::for(120000)->milliseconds()));
    }

    #[Test]
    public function it_keeps_tokens_when_client_credentials_are_rejected(): void
    {
        $user = $this->userWithExpiredToken();

        Http::fake([self::BASE . '/oauth/token' => Http::response(['error' => 'invalid_client'], 401)]);

        $this->artisan('update:member:data')->assertSuccessful();

        $this->assertKeepsOldTokens($user);
        Sleep::assertNeverSlept();
    }

    #[Test]
    public function it_keeps_tokens_when_the_provider_is_down(): void
    {
        $user = $this->userWithExpiredToken();

        Http::fake([self::BASE . '/oauth/token' => Http::response('Bad Gateway', 502)]);

        $this->artisan('update:member:data')->assertSuccessful();

        $this->assertKeepsOldTokens($user);
    }

    private function assertKeepsOldTokens(User $user): void
    {
        $user->refresh();
        $this->assertSame('old-access', $user->access_token);
        $this->assertSame('old-refresh', $user->refresh_token);
        $this->assertSame(now()->subHour()->timestamp, (int) $user->token_expires);
    }
}
