<?php

namespace Tests\Feature;

use anlutro\LaravelSettings\Facade as Setting;
use App\Helpers\VatsimRating;
use App\Models\Area;
use App\Models\AtcActivity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class UserIndexTest extends TestCase
{
    use RefreshDatabase;

    private function memberWithActivity(VatsimRating $rating, bool $atcActive): User
    {
        $user = User::factory()->member()->create(['rating' => $rating]);
        AtcActivity::create(['user_id' => $user->id, 'area_id' => Area::factory()->create()->id, 'hours' => 0, 'atc_active' => $atcActive]);

        return $user;
    }

    #[Test]
    public function only_active_controllers_rated_s1_or_above_are_flagged_active(): void
    {
        config(['vatsim.core_api_token' => 'token']);
        Setting::set('atcActivityBasedOnTotalHours', false);

        $active = $this->memberWithActivity(VatsimRating::S1, true);
        $shortOfActivity = $this->memberWithActivity(VatsimRating::S2, false);
        $observer = $this->memberWithActivity(VatsimRating::OBS, true);

        $items = collect([$active, $shortOfActivity, $observer])->map(fn (User $user): array => [
            'id' => $user->id,
            'name_first' => $user->first_name,
            'name_last' => $user->last_name,
            'rating' => $user->rating->value,
            'reg_date' => '2020-01-01T00:00:00',
        ])->all();
        Http::fake(['api.vatsim.net/*' => Http::response(['count' => count($items), 'items' => $items])]);

        $admin = User::factory()->create();
        $admin->roleAssignments()->create(['role' => 'admin', 'area_id' => null]);

        $users = $this->actingAs($admin)->get(route('users'))->assertOk()->viewData('users');

        $this->assertTrue($users[$active->id]['active']);
        $this->assertFalse($users[$shortOfActivity->id]['active']);
        $this->assertFalse($users[$observer->id]['active']);
    }
}
