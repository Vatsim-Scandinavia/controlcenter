<?php

namespace App\Helpers;

use App\Models\User;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class OAuthHelper
{
    /**
     * How often to retry a request the OAuth provider rate limits.
     */
    private const RATE_LIMIT_RETRIES = 3;

    /**
     * Upper bound on a single Retry-After wait, in seconds.
     */
    private const MAX_RETRY_AFTER = 120;

    protected $baseUrl;

    public function __construct()
    {
        $this->baseUrl = config('oauth.base');
    }

    /**
     * A request that waits out the provider's Retry-After on 429 and tries again.
     */
    protected function request(): PendingRequest
    {
        return Http::acceptJson()->retry(
            self::RATE_LIMIT_RETRIES + 1,
            fn (int $attempt, Throwable $e) => self::retryAfterSeconds($e) * 1000,
            fn (Throwable $e) => $e instanceof RequestException && $e->response->status() === 429,
            throw: false,
        );
    }

    private static function retryAfterSeconds(Throwable $e): int
    {
        $header = $e instanceof RequestException ? $e->response->header('Retry-After') : '';

        // Laravel's throttle sends whole seconds. Fall back to its one-minute window.
        $seconds = is_numeric($header) ? (int) $header : 60;

        return max(1, min($seconds, self::MAX_RETRY_AFTER));
    }

    public function fetchUser(User $user)
    {
        try {
            $response = $this->request()
                ->withToken($user->access_token)
                ->get($this->baseUrl . '/api/user');
        } catch (ConnectionException $e) {
            Log::critical($e->getMessage());

            return false;
        }

        if ($response->failed()) {
            Log::critical('OAuth user fetch failed', self::logContext($user, $response));

            return false;
        }

        return $response->object();
    }

    /**
     * Swap the user's refresh token for a new token pair.
     *
     * Returns the new tokens, false when the provider rejects the refresh
     * token for good, or null when the refresh failed for another reason
     * and should be tried again later. Only false means the stored tokens
     * are useless.
     */
    public function refreshToken(User $user): object|false|null
    {
        try {
            $response = $this->request()
                ->asForm()
                ->post($this->baseUrl . '/oauth/token', [
                    'grant_type' => 'refresh_token',
                    'refresh_token' => $user->refresh_token,
                    'client_id' => config('oauth.id'),
                    'client_secret' => config('oauth.secret'),
                    'scope' => implode(' ', config('oauth.scopes')),
                ]);
        } catch (ConnectionException $e) {
            Log::critical($e->getMessage());

            return null;
        }

        if ($response->successful()) {
            return $response->object();
        }

        // An expired, revoked or unknown refresh token. Any other failure,
        // such as rate limiting, an outage or bad client credentials, says
        // nothing about this member's token.
        if ($response->status() === 400 && $response->json('error') === 'invalid_grant') {
            return false;
        }

        Log::critical('OAuth token refresh failed', self::logContext($user, $response));

        return null;
    }

    /**
     * @return array{user: int, status: int, error: mixed}
     */
    private static function logContext(User $user, Response $response): array
    {
        return [
            'user' => $user->id,
            'status' => $response->status(),
            'error' => $response->json('error') ?? $response->json('message'),
        ];
    }
}
