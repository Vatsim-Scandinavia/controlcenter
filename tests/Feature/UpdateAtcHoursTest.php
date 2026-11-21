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
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\Support\CreatesVisitors;
use Tests\TestCase;

class UpdateAtcHoursTest extends TestCase
{
    use CreatesVisitors;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Setting::shouldReceive('get')->with('atcActivityAllowReactivation')->andReturn(false);
    }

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
     * Mocks the settings the command reads and puts the app in division mode.
     */
    private function configureCommand(): void
    {
        Setting::shouldReceive('get')->with('atcActivityQualificationPeriod', 12)->andReturn(12);
        Setting::shouldReceive('get')->with('atcActivityRequirement', 10)->andReturn(10);
        Setting::shouldReceive('get')->with('atcActivityGracePeriod', 12)->andReturn(12);

        Config::set('app.mode', 'division');
        Config::set('app.owner_code', 'VATSCA');
    }

    /**
     * Creates an area with a single position using the given callsign.
     */
    private function makeAreaWithPosition(string $callsign): Area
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
    public function a_visitors_hours_are_only_synced_for_their_endorsed_area(): void
    {
        $this->configureCommand();

        $endorsedArea = $this->makeAreaWithPosition('EFHK_APP');
        $otherArea = $this->makeAreaWithPosition('EFES_APP');
        $visitor = $this->createVisitor($endorsedArea);

        $this->fakeSessionsOn(['EFHK_APP', 'EFES_APP']);

        $this->artisan('update:atc:hours')->assertExitCode(0);

        $this->assertNotNull(
            AtcActivity::where('user_id', $visitor->id)->where('area_id', $endorsedArea->id)->first(),
            'Expected an AtcActivity row for the endorsed area'
        );
        $this->assertNull(
            AtcActivity::where('user_id', $visitor->id)->where('area_id', $otherArea->id)->first(),
            'Did not expect an AtcActivity row for an area the visitor is not endorsed in'
        );
    }

    #[Test]
    public function a_visitors_first_activity_row_is_created_active_with_a_30_day_grace_period_regardless_of_hours(): void
    {
        $this->freezeSecond();
        $this->configureCommand();

        $area = $this->makeAreaWithPosition('EFHK_APP');
        $visitor = $this->createVisitor($area);

        $this->fakeSessionsOn([]);

        $this->artisan('update:atc:hours')->assertExitCode(0);

        $activity = AtcActivity::where('user_id', $visitor->id)->where('area_id', $area->id)->first();

        $this->assertNotNull($activity, 'Expected a row to be created even with zero hours');
        $this->assertTrue($activity->atc_active);
        $this->assertTrue(
            $activity->start_of_grace_period->equalTo(now()->subMonths(12)->addDays(30)),
            'Expected the grace period to be backdated so it ends 30 days from now'
        );
    }

    /**
     * @return array<string, array{array<int, string>, ?float}>
     */
    public static function memberNewAreaSessionsProvider(): array
    {
        return [
            'zero hours creates no row' => [[], null],
            'positive hours creates a row' => [['EFES_APP'], 1.0],
        ];
    }

    /**
     * getAssociatedActiveAtcMembers() only selects members that already have an
     * active row somewhere, so the member gets one in another area to stay in
     * the sync, and the new area under test starts without a row.
     *
     * @param  array<int, string>  $sessionCallsigns
     */
    #[Test]
    #[DataProvider('memberNewAreaSessionsProvider')]
    public function a_members_first_activity_row_in_a_new_area_is_only_created_when_hours_are_positive(array $sessionCallsigns, ?float $expectedHours): void
    {
        $this->configureCommand();

        $areaWithExistingRow = $this->makeAreaWithPosition('EFHK_APP');
        $newArea = $this->makeAreaWithPosition('EFES_APP');

        $member = User::factory()->create(['rating' => VatsimRating::C1, 'division' => 'VATSCA']);
        AtcActivity::create(['user_id' => $member->id, 'area_id' => $areaWithExistingRow->id, 'hours' => 5, 'atc_active' => true]);

        $this->fakeSessionsOn($sessionCallsigns);

        $this->artisan('update:atc:hours')->assertExitCode(0);

        $activity = AtcActivity::where('user_id', $member->id)->where('area_id', $newArea->id)->first();

        $this->assertSame($expectedHours, $activity?->hours, 'A row is created for a new area only when the member has hours there');
        $this->assertFalse((bool) $activity?->atc_active, 'A member\'s new row starts inactive, unlike a visitor\'s');
    }
}
