<?php

namespace Tests\Feature;

use anlutro\LaravelSettings\Facade as Setting;
use App\Models\Area;
use App\Models\AtcActivity;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\Support\CreatesVisitors;
use Tests\TestCase;

/**
 * A Visiting endorsement alone does not let a Visitor control online. They
 * must be active as ATC in the endorsed area, like a Member.
 */
class VisitorControlAccessTest extends TestCase
{
    use CreatesVisitors;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Setting::set('atcActivityRequirement', 10);
    }

    /**
     * @return array<string, array{bool}>
     */
    public static function activityModes(): array
    {
        return [
            'per area' => [false],
            'total hours' => [true],
        ];
    }

    private function createActivity(User $user, Area $area, bool $active = true): AtcActivity
    {
        return AtcActivity::create(['user_id' => $user->id, 'area_id' => $area->id, 'hours' => 40, 'atc_active' => $active]);
    }

    #[Test]
    #[DataProvider('activityModes')]
    public function a_visitor_with_no_activity_is_not_allowed_to_control(bool $basedOnTotalHours): void
    {
        Setting::set('atcActivityBasedOnTotalHours', $basedOnTotalHours);
        $area = Area::factory()->create();
        $visitor = $this->createVisitor($area);

        $this->assertFalse($visitor->isAllowedToControlOnline($area));
        $this->assertFalse($visitor->isAllowedToControlOnline());
    }

    #[Test]
    #[DataProvider('activityModes')]
    public function an_active_visitor_is_allowed_to_control_only_in_their_endorsed_area(bool $basedOnTotalHours): void
    {
        Setting::set('atcActivityBasedOnTotalHours', $basedOnTotalHours);
        $area = Area::factory()->create();
        $otherArea = Area::factory()->create();
        $visitor = $this->createVisitor($area);
        $this->createActivity($visitor, $area);

        $this->assertTrue($visitor->isAllowedToControlOnline($area));
        $this->assertTrue($visitor->isAllowedToControlOnline());
        $this->assertFalse($visitor->isAllowedToControlOnline($otherArea));
    }

    /**
     * @return array<string, array{bool, string}>
     */
    public static function endedEndorsementProvider(): array
    {
        return [
            'per area, revoked' => [false, 'revoked'],
            'per area, expired' => [false, 'expired'],
            'total hours, revoked' => [true, 'revoked'],
            'total hours, expired' => [true, 'expired'],
        ];
    }

    #[Test]
    #[DataProvider('endedEndorsementProvider')]
    public function ending_the_visiting_endorsement_stops_access_at_once(bool $basedOnTotalHours, string $endingAttribute): void
    {
        Setting::set('atcActivityBasedOnTotalHours', $basedOnTotalHours);
        $area = Area::factory()->create();
        $visitor = $this->createVisitor($area);
        $this->createActivity($visitor, $area);

        $visitor->endorsements()->first()->forceFill([$endingAttribute => true])->save();

        $this->assertFalse($visitor->fresh()->isAllowedToControlOnline($area));
    }

    #[Test]
    public function ending_one_visiting_endorsement_keeps_access_where_another_still_applies(): void
    {
        Setting::set('atcActivityBasedOnTotalHours', false);
        $endedArea = Area::factory()->create();
        $coveredArea = Area::factory()->create();
        $visitor = $this->createVisitor($endedArea);
        $this->grantVisitingEndorsement($visitor, $coveredArea);
        $this->createActivity($visitor, $endedArea);
        $this->createActivity($visitor, $coveredArea);

        $visitor->endorsements()->whereHas('areas', fn (Builder $query): Builder => $query->where('areas.id', $endedArea->id))->first()->forceFill(['revoked' => true])->save();

        $visitor = $visitor->fresh();
        $this->assertFalse($visitor->isAllowedToControlOnline($endedArea));
        $this->assertTrue($visitor->isAllowedToControlOnline($coveredArea));
    }

    #[Test]
    public function a_members_access_follows_their_activity(): void
    {
        Setting::set('atcActivityBasedOnTotalHours', false);
        $area = Area::factory()->create();
        $member = User::factory()->member()->create();
        $activity = $this->createActivity($member, $area);

        $this->assertTrue($member->isAllowedToControlOnline($area));

        $activity->update(['atc_active' => false]);

        $this->assertFalse($member->fresh()->isAllowedToControlOnline($area));
    }
}
