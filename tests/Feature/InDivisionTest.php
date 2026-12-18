<?php

namespace Tests\Feature;

use anlutro\LaravelSettings\Facade as Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class InDivisionTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Asserts isInDivision() and scopeInDivision() agree, and that exactly
     * the expected users are in the division.
     *
     * @param  array<int, User>  $users
     * @param  array<int, User>  $expectedInDivision
     */
    private function assertInDivision(array $users, array $expectedInDivision): void
    {
        $scoped = User::inDivision()->pluck('id')->all();
        $outside = User::outsideDivision()->pluck('id')->all();
        $expectedIds = collect($expectedInDivision)->pluck('id')->all();

        foreach ($users as $user) {
            $this->assertSame(in_array($user->id, $expectedIds), $user->fresh()->isInDivision(), "isInDivision() for user {$user->id}");
            $this->assertSame(in_array($user->id, $expectedIds), in_array($user->id, $scoped), "scopeInDivision() for user {$user->id}");
            $this->assertSame(! in_array($user->id, $expectedIds), in_array($user->id, $outside), "scopeOutsideDivision() for user {$user->id}");
        }
    }

    #[Test]
    public function in_subdivision_mode_the_owner_and_accepted_subdivisions_are_in_the_division(): void
    {
        Config::set('app.mode', 'subdivision');
        Config::set('app.owner_code', 'SCA');
        Setting::set('trainingSubDivisions', 'SCA, ABC');

        $owner = User::factory()->create(['subdivision' => 'SCA']);
        $accepted = User::factory()->create(['subdivision' => 'ABC']);
        $other = User::factory()->create(['subdivision' => 'XYZ']);
        $none = User::factory()->create(['subdivision' => null]);

        $this->assertInDivision([$owner, $accepted, $other, $none], [$owner, $accepted]);
        $this->assertTrue($owner->isMember());
        $this->assertFalse($accepted->isMember());
    }

    #[Test]
    public function in_subdivision_mode_the_owner_is_in_the_division_even_if_the_setting_leaves_it_out(): void
    {
        Config::set('app.mode', 'subdivision');
        Config::set('app.owner_code', 'SCA');
        Setting::set('trainingSubDivisions', '');

        $owner = User::factory()->create(['subdivision' => 'SCA']);
        $none = User::factory()->create(['subdivision' => null]);

        $this->assertInDivision([$owner, $none], [$owner]);
    }

    #[Test]
    public function in_division_mode_only_the_owning_division_is_in_the_division(): void
    {
        Config::set('app.mode', 'division');
        Config::set('app.owner_code', 'VATSCA');
        Setting::set('trainingSubDivisions', 'ABC');

        $member = User::factory()->create(['division' => 'VATSCA', 'subdivision' => 'XYZ']);
        $accepted = User::factory()->create(['division' => 'EUD', 'subdivision' => 'ABC']);

        $this->assertInDivision([$member, $accepted], [$member]);
    }

    #[Test]
    public function the_other_users_list_shows_users_outside_the_division_with_their_visiting_endorsements_loaded(): void
    {
        Config::set('app.mode', 'division');
        Config::set('app.owner_code', 'VATSCA');

        $admin = User::factory()->create(['division' => 'VATSCA']);
        $admin->roleAssignments()->create(['role' => 'admin', 'area_id' => null]);
        $outsider = User::factory()->create(['division' => 'EUD']);

        $users = $this->actingAs($admin)->get(route('users.other'))->assertOk()->viewData('users');

        $this->assertTrue($users->contains($outsider));
        $this->assertFalse($users->contains($admin));
        $this->assertTrue($users->every(fn (User $user): bool => $user->relationLoaded('visitingEndorsements')));
    }
}
