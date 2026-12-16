<?php

namespace Tests\Feature;

use App\Helpers\VatsimRating;
use App\Models\Area;
use App\Models\AtcActivity;
use App\Models\User;
use App\Services\AtcActivityService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\Support\CreatesVisitors;
use Tests\TestCase;

class VisitorGracePeriodTest extends TestCase
{
    use CreatesVisitors;
    use RefreshDatabase;

    private function grant(User $user, Area $area): void
    {
        app(AtcActivityService::class)->grantVisitorGracePeriod($user, [$area]);
    }

    #[Test]
    public function a_visitor_gets_an_active_row_with_30_days_of_grace(): void
    {
        $this->freezeSecond();
        $area = Area::factory()->create();
        $visitor = $this->createVisitor($area);

        $this->grant($visitor, $area);

        $activity = AtcActivity::where('user_id', $visitor->id)->sole();
        $this->assertTrue($activity->atc_active);
        $this->assertEquals(0, $activity->hours);
        $this->assertTrue($activity->grace_until->equalTo(now()->addDays(30)));
    }

    #[Test]
    public function an_existing_inactive_row_is_reactivated_and_keeps_its_hours(): void
    {
        $this->freezeSecond();
        $area = Area::factory()->create();
        $visitor = $this->createVisitor($area);
        AtcActivity::create(['user_id' => $visitor->id, 'area_id' => $area->id, 'hours' => 3, 'atc_active' => false, 'grace_until' => now()->subYear()]);

        $this->grant($visitor, $area);

        $activity = AtcActivity::where('user_id', $visitor->id)->sole();
        $this->assertTrue($activity->atc_active);
        $this->assertEquals(3, $activity->hours);
        $this->assertTrue($activity->grace_until->equalTo(now()->addDays(30)));
    }

    #[Test]
    public function a_longer_grace_period_is_kept(): void
    {
        $this->freezeSecond();
        $area = Area::factory()->create();
        $visitor = $this->createVisitor($area);
        AtcActivity::create(['user_id' => $visitor->id, 'area_id' => $area->id, 'atc_active' => true, 'grace_until' => now()->addMonths(6)]);

        $this->grant($visitor, $area);

        $this->assertTrue(AtcActivity::where('user_id', $visitor->id)->sole()->grace_until->equalTo(now()->addMonths(6)));
    }

    #[Test]
    public function granting_twice_keeps_one_row(): void
    {
        $area = Area::factory()->create();
        $visitor = $this->createVisitor($area);

        $this->grant($visitor, $area);
        $this->grant($visitor, $area);

        $this->assertSame(1, AtcActivity::where('user_id', $visitor->id)->count());
    }

    #[Test]
    public function no_grace_is_granted_outside_the_endorsed_areas(): void
    {
        $visitor = $this->createVisitor(Area::factory()->create());

        $this->grant($visitor, Area::factory()->create());

        $this->assertFalse(AtcActivity::where('user_id', $visitor->id)->exists());
    }

    #[Test]
    public function members_and_users_below_s1_are_not_visitors(): void
    {
        $area = Area::factory()->create();
        $member = $this->createVisitor($area, User::factory()->member()->make()->only(config('app.mode')));
        $observer = $this->createVisitor($area, ['rating' => VatsimRating::OBS]);

        $this->grant($member, $area);
        $this->grant($observer, $area);

        $this->assertFalse(AtcActivity::whereIn('user_id', [$member->id, $observer->id])->exists());
    }

    #[Test]
    public function a_user_without_a_rating_is_not_a_visitor(): void
    {
        $unrated = User::factory()->make(['rating' => null, 'division' => 'ZZZZ', 'subdivision' => null]);

        $this->assertEmpty(app(AtcActivityService::class)->grantVisitorGracePeriod($unrated, [Area::factory()->create()]));
    }
}
