<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use PHPUnit\Framework\Attributes\Test;
use Tests\Support\CreatesRoleAssignedUsers;
use Tests\TestCase;

class UserSearchTest extends TestCase
{
    use CreatesRoleAssignedUsers;
    use RefreshDatabase;

    #[Test]
    public function it_matches_a_case_insensitive_pattern_across_the_full_name(): void
    {
        $admin = $this->admin();
        $user = User::factory()->create(['first_name' => 'Web', 'last_name' => 'Ten']);
        User::factory()->create(['first_name' => 'Web', 'last_name' => 'Other']);

        $this->actingAs($admin)->getJson(route('user.search', ['query' => 'B t']))
            ->assertOk()
            ->assertExactJson([['id' => $user->id, 'name' => 'Web Ten']]);
    }

    #[Test]
    public function it_matches_partial_user_ids(): void
    {
        $admin = $this->admin();
        $user = User::factory()->create(['id' => 987654321, 'first_name' => 'Alex', 'last_name' => 'Example']);

        $this->actingAs($admin)->getJson(route('user.search', ['query' => '8765432']))
            ->assertOk()
            ->assertExactJson([['id' => $user->id, 'name' => 'Alex Example']]);
    }

    #[Test]
    public function it_returns_no_results_for_short_or_unmatched_queries(): void
    {
        $admin = $this->admin();
        User::factory()->create(['first_name' => 'Web', 'last_name' => 'Ten']);

        foreach (['W', 'no-such-person'] as $query) {
            $this->actingAs($admin)->getJson(route('user.search', ['query' => $query]))
                ->assertOk()->assertExactJson([]);
        }
    }

    #[Test]
    public function it_limits_results_after_authorization_and_orders_by_recent_login(): void
    {
        $viewer = User::factory()->create(['first_name' => 'Viewer', 'last_name' => 'Example']);
        $hidden = User::factory()->create(['first_name' => 'Searchable', 'last_name' => 'Hidden', 'last_login' => now()]);
        $visible = collect(range(1, 11))->map(fn ($i) => User::factory()->create([
            'first_name' => 'Searchable',
            'last_name' => "Person{$i}",
            'last_login' => now()->subDays($i),
        ]));

        Gate::before(fn ($user, $ability, $arguments) => $ability === 'view' && ($arguments[0] ?? null) instanceof User
            ? $arguments[0]->id !== $hidden->id
            : null);

        $expected = $visible->take(10)->map(fn ($user) => ['id' => $user->id, 'name' => $user->name])->all();
        $this->actingAs($viewer)->getJson(route('user.search', ['query' => 'Searchable']))
            ->assertOk()->assertExactJson($expected);
    }
}
