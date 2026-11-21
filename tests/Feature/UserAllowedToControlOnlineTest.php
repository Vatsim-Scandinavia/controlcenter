<?php

namespace Tests\Feature;

use anlutro\LaravelSettings\Facade as Setting;
use App\Models\Area;
use App\Models\AtcActivity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\Support\CreatesVisitors;
use Tests\TestCase;

class UserAllowedToControlOnlineTest extends TestCase
{
    use CreatesVisitors;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Setting::set('atcActivityBasedOnTotalHours', false);
    }

    #[Test]
    public function a_visitor_with_no_activity_is_not_allowed_to_control(): void
    {
        $area = Area::factory()->create();
        $visitor = $this->createVisitor($area);

        $this->assertFalse($visitor->isAllowedToControlOnline($area));
    }

    #[Test]
    public function a_visitor_who_is_atc_active_is_allowed_to_control(): void
    {
        $area = Area::factory()->create();
        $visitor = $this->createVisitor($area);

        AtcActivity::create([
            'user_id' => $visitor->id,
            'area_id' => $area->id,
            'atc_active' => true,
        ]);

        $this->assertTrue($visitor->isAllowedToControlOnline($area));
    }

    #[Test]
    public function a_members_eligibility_follows_their_activity(): void
    {
        $area = Area::factory()->create();
        $member = User::factory()->create();

        AtcActivity::create([
            'user_id' => $member->id,
            'area_id' => $area->id,
            'atc_active' => true,
        ]);

        $this->assertTrue($member->isAllowedToControlOnline($area));

        AtcActivity::where('user_id', $member->id)->update(['atc_active' => false]);
        $member->refresh();

        $this->assertFalse($member->isAllowedToControlOnline($area));
    }
}
