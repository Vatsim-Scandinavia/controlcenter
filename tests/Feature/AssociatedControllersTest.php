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
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Who the hours sync (update:atc:hours) picks up.
 */
class AssociatedControllersTest extends TestCase
{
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
}
