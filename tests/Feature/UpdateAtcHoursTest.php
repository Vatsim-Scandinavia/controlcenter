<?php

namespace Tests\Feature;

use anlutro\LaravelSettings\Facade as Setting;
use App\Helpers\VatsimRating;
use App\Models\Area;
use App\Models\AtcActivity;
use App\Models\Position;
use App\Models\User;
use Carbon\Carbon;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use PHPUnit\Framework\Attributes\Test;
use Tests\Support\CreatesVisitors;
use Tests\TestCase;

class UpdateAtcHoursTest extends TestCase
{
    use CreatesVisitors;
    use RefreshDatabase;

    /**
     * Tests that hours are calculated correctly based on a custom qualification period.
     *
     * Sets qualification period to 6 months and verifies:
     * - Only sessions within the qualification period are counted in hours_in_period
     * - All sessions (regardless of period) are counted in total hours
     *
     * Creates two sessions: one 3 months ago (within 6-month period) and one 9 months ago (outside period).
     * Expects hours_in_period to be 1.0 (only the recent session) and total hours to be 2.0 (both sessions).
     */
    #[Test]
    public function it_calculates_hours_based_on_custom_qualification_period(): void
    {
        Setting::shouldReceive('get')->with('atcActivityAllowReactivation')->andReturn(false);
        Setting::shouldReceive('get')->with('atcActivityQualificationPeriod', 12)->andReturn(6);
        Setting::shouldReceive('get')->with('atcActivityRequirement', 10)->andReturn(10);

        $area = Area::factory()->create();
        Position::forceCreate([
            'callsign' => 'EFHK_APP',
            'area_id' => $area->id,
            'frequency' => '119.100',
            'name' => 'Helsinki Radar',
            'fir' => 'EFIN',
            'rating' => 4,
        ]);

        $user = User::factory()->create(['rating' => VatsimRating::C1]);

        Config::set('app.mode', 'division');
        Config::set('app.owner_code', 'VATSCA');
        $user->division = 'VATSCA';
        $user->save();

        AtcActivity::create([
            'user_id' => $user->id,
            'area_id' => $area->id,
            'hours' => 10,
            'atc_active' => true,
        ]);

        $now = Carbon::now();
        $results = [
            (object) [
                'callsign' => 'EFHK_APP',
                'minutes_on_callsign' => '60',
                'start' => $now->copy()->subMonths(3)->toDateTimeString(),
            ],
            (object) [
                'callsign' => 'EFHK_APP',
                'minutes_on_callsign' => '60',
                'start' => $now->copy()->subMonths(9)->toDateTimeString(),
            ],
        ];

        $mockBody = json_encode(['results' => $results]);
        $mock = new MockHandler([
            new Response(200, [], $mockBody),
        ]);
        $handlerStack = HandlerStack::create($mock);
        $client = new Client(['handler' => $handlerStack]);

        $this->app->instance(Client::class, $client);

        $this->artisan('update:atc:hours')
            ->assertExitCode(0);

        $activity = AtcActivity::where('user_id', $user->id)
            ->where('area_id', $area->id)
            ->first();

        $this->assertEquals(1.0, $activity->hours_in_period, 'Hours in period should be 1.0 (only recent session)');
        $this->assertEquals(2.0, $activity->hours, 'Total hours should be 2.0 (all sessions)');
    }

    /**
     * Sets the settings the command reads and puts the app in division mode.
     */
    private function configureCommand(): void
    {
        Setting::set('atcActivityAllowReactivation', false);
        Setting::set('atcActivityQualificationPeriod', 12);

        Config::set('app.mode', 'division');
        Config::set('app.owner_code', 'VATSCA');
    }

    private function createAreaWithPosition(string $callsign): Area
    {
        $area = Area::factory()->create();
        Position::factory()->create(['callsign' => $callsign, 'area_id' => $area->id]);

        return $area;
    }

    /**
     * Fakes the VATSIM stats API to return one 60-minute session a month ago per callsign.
     *
     * @param  array<int, string>  $callsigns
     */
    private function fakeSessionsOn(array $callsigns): void
    {
        $results = array_map(fn (string $callsign): object => (object) [
            'callsign' => $callsign,
            'minutes_on_callsign' => '60',
            'start' => Carbon::now()->subMonths(1)->toDateTimeString(),
        ], $callsigns);

        $mock = new MockHandler([new Response(200, [], json_encode(['results' => $results]))]);
        $this->app->instance(Client::class, new Client(['handler' => HandlerStack::create($mock)]));
    }

    #[Test]
    public function a_visitor_gets_an_active_grace_period_row_in_each_endorsed_area_and_none_elsewhere(): void
    {
        $this->freezeSecond();
        $this->configureCommand();
        $areaWithSessions = $this->createAreaWithPosition('EFHK_APP');
        $areaWithoutSessions = $this->createAreaWithPosition('ESSA_APP');
        $otherArea = $this->createAreaWithPosition('EFES_APP');
        $visitor = $this->createVisitor([$areaWithSessions, $areaWithoutSessions]);

        $this->fakeSessionsOn(['EFHK_APP', 'EFES_APP']);

        $this->artisan('update:atc:hours')->assertExitCode(0);

        $activities = AtcActivity::where('user_id', $visitor->id)->get()->keyBy('area_id');
        $this->assertEqualsCanonicalizing([$areaWithSessions->id, $areaWithoutSessions->id], $activities->keys()->all());
        foreach ($activities as $activity) {
            $this->assertTrue($activity->atc_active);
            $this->assertTrue($activity->grace_until->equalTo(now()->addDays(30)));
        }
        $this->assertEquals(1.0, $activities[$areaWithSessions->id]->hours);
        $this->assertEquals(1.0, $activities[$areaWithSessions->id]->hours_in_period);
        $this->assertEquals(0.0, $activities[$areaWithoutSessions->id]->hours);
        $this->assertTrue($visitor->fresh()->isAtcActive($areaWithoutSessions));
    }

    #[Test]
    public function a_members_first_row_in_an_area_needs_hours_and_starts_inactive(): void
    {
        $this->configureCommand();
        $areaWithExistingRow = $this->createAreaWithPosition('EFHK_APP');
        $areaWithSessions = $this->createAreaWithPosition('EFES_APP');
        $areaWithoutSessions = $this->createAreaWithPosition('ESSA_APP');
        $member = User::factory()->member()->create(['rating' => VatsimRating::C1]);
        AtcActivity::create(['user_id' => $member->id, 'area_id' => $areaWithExistingRow->id, 'hours' => 5, 'atc_active' => true]);

        $this->fakeSessionsOn(['EFES_APP']);

        $this->artisan('update:atc:hours')->assertExitCode(0);

        $activity = AtcActivity::where('user_id', $member->id)->where('area_id', $areaWithSessions->id)->first();
        $this->assertEquals(1.0, $activity->hours);
        $this->assertEquals(1.0, $activity->hours_in_period);
        $this->assertFalse($activity->atc_active);
        $this->assertNull($activity->grace_until);
        $this->assertFalse(AtcActivity::where('user_id', $member->id)->where('area_id', $areaWithoutSessions->id)->exists());
    }
}
