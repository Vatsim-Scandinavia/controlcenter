<?php

namespace Tests\Feature;

use anlutro\LaravelSettings\Facade as Setting;
use App\Helpers\VatsimRating;
use App\Models\Area;
use App\Models\AtcActivity;
use App\Models\User;
use App\Services\AtcActivityService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\Support\CreatesVisitors;
use Tests\TestCase;

/**
 * Who the hours sync (update:atc:hours) picks up.
 */
class AssociatedControllersTest extends TestCase
{
    use CreatesVisitors;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Config::set('app.mode', 'subdivision');
        Config::set('app.owner_code', 'SCA');
        Setting::set('trainingSubDivisions', 'SCA,ABC');
    }

    private function createActiveController(string $subdivision): User
    {
        $user = User::factory()->create(['rating' => VatsimRating::C1, 'subdivision' => $subdivision]);
        AtcActivity::create(['user_id' => $user->id, 'area_id' => Area::factory()->create()->id, 'atc_active' => true]);

        return $user;
    }

    #[Test]
    public function controllers_of_the_owner_and_accepted_subdivisions_are_synced(): void
    {
        $owner = $this->createActiveController('SCA');
        $accepted = $this->createActiveController('ABC');
        $outsider = $this->createActiveController('XYZ');

        $controllers = app(AtcActivityService::class)->associatedControllers();

        $this->assertTrue($controllers->contains('id', $owner->id));
        $this->assertTrue($controllers->contains('id', $accepted->id));
        $this->assertFalse($controllers->contains('id', $outsider->id));
    }

    #[Test]
    public function a_current_visitor_with_no_activity_row_is_synced(): void
    {
        $visitor = $this->createVisitor(Area::factory()->create());

        $this->assertTrue(app(AtcActivityService::class)->associatedControllers()->contains('id', $visitor->id));
    }

    /**
     * @return array<string, array{array<string, bool>}>
     */
    public static function lapsedEndorsementProvider(): array
    {
        return [
            'expired' => [['expired' => true]],
            'revoked' => [['revoked' => true]],
        ];
    }

    /**
     * @param  array<string, bool>  $endorsementAttributes
     */
    #[Test]
    #[DataProvider('lapsedEndorsementProvider')]
    public function a_visitor_whose_endorsement_lapsed_is_not_synced(array $endorsementAttributes): void
    {
        $visitor = $this->createVisitor(Area::factory()->create(), endorsementAttributes: $endorsementAttributes);

        $this->assertFalse(app(AtcActivityService::class)->associatedControllers(includeInactive: true)->contains('id', $visitor->id));
    }

    #[Test]
    public function a_visitor_below_s1_is_not_synced(): void
    {
        $visitor = $this->createVisitor(Area::factory()->create(), ['rating' => VatsimRating::OBS]);

        $this->assertFalse(app(AtcActivityService::class)->associatedControllers(includeInactive: true)->contains('id', $visitor->id));
    }

    #[Test]
    public function an_inactive_visitor_is_synced_only_when_inactive_controllers_are_included(): void
    {
        $area = Area::factory()->create();
        $visitor = $this->createVisitor($area);
        AtcActivity::create(['user_id' => $visitor->id, 'area_id' => $area->id, 'atc_active' => false]);

        $service = app(AtcActivityService::class);

        $this->assertFalse($service->associatedControllers(includeInactive: false)->contains('id', $visitor->id));
        $this->assertTrue($service->associatedControllers(includeInactive: true)->contains('id', $visitor->id));
    }

    #[Test]
    public function an_inactive_visitor_with_an_endorsed_area_that_has_no_row_yet_is_synced(): void
    {
        $oldArea = Area::factory()->create();
        $visitor = $this->createVisitor($oldArea);
        $this->grantVisitingEndorsement($visitor, Area::factory()->create());
        AtcActivity::create(['user_id' => $visitor->id, 'area_id' => $oldArea->id, 'atc_active' => false]);

        $this->assertTrue(app(AtcActivityService::class)->associatedControllers(includeInactive: false)->contains('id', $visitor->id));
    }
}
