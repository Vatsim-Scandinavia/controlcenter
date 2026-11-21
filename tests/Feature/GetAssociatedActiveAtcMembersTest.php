<?php

namespace Tests\Feature;

use App\Helpers\VatsimRating;
use App\Models\Area;
use App\Models\AtcActivity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\Support\CreatesVisitors;
use Tests\TestCase;

class GetAssociatedActiveAtcMembersTest extends TestCase
{
    use CreatesVisitors;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Config::set('app.mode', 'division');
        Config::set('app.owner_code', 'VATSCA');
    }

    #[Test]
    public function a_current_visitor_with_no_activity_row_is_included(): void
    {
        $area = Area::factory()->create();
        $visitor = $this->createVisitor($area);

        $members = User::getAssociatedActiveAtcMembers(true);

        $this->assertTrue($members->contains('id', $visitor->id));
    }

    /**
     * @return array<string, array{bool, bool}>
     */
    public static function lapsedEndorsementProvider(): array
    {
        return [
            'expired' => [false, true],
            'revoked' => [true, false],
        ];
    }

    #[Test]
    #[DataProvider('lapsedEndorsementProvider')]
    public function a_visitor_whose_endorsement_lapsed_is_excluded(bool $revoked, bool $expired): void
    {
        $area = Area::factory()->create();
        $visitor = $this->createVisitor($area, endorsementAttributes: ['revoked' => $revoked, 'expired' => $expired]);

        $members = User::getAssociatedActiveAtcMembers(true);

        $this->assertFalse($members->contains('id', $visitor->id));
    }

    #[Test]
    public function an_already_inactive_visitor_is_excluded_when_only_active_controllers_are_requested(): void
    {
        $area = Area::factory()->create();
        $visitor = $this->createVisitor($area);
        AtcActivity::create(['user_id' => $visitor->id, 'area_id' => $area->id, 'atc_active' => false]);

        $members = User::getAssociatedActiveAtcMembers(true);

        $this->assertFalse($members->contains('id', $visitor->id));
    }

    #[Test]
    public function an_inactive_visitor_with_an_endorsed_area_that_has_no_row_yet_is_included(): void
    {
        $oldArea = Area::factory()->create();
        $newArea = Area::factory()->create();
        $visitor = $this->createVisitor($oldArea);
        $this->grantVisitingEndorsement($visitor, $newArea);
        AtcActivity::create(['user_id' => $visitor->id, 'area_id' => $oldArea->id, 'atc_active' => false]);

        $members = User::getAssociatedActiveAtcMembers(true);

        $this->assertTrue($members->contains('id', $visitor->id));
    }

    #[Test]
    public function an_active_member_is_included(): void
    {
        $member = User::factory()->create(['rating' => VatsimRating::C1, 'division' => 'VATSCA']);
        $area = Area::factory()->create();
        AtcActivity::create(['user_id' => $member->id, 'area_id' => $area->id, 'atc_active' => true]);

        $members = User::getAssociatedActiveAtcMembers(true);

        $this->assertTrue($members->contains('id', $member->id));
    }
}
