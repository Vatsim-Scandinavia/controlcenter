<?php

namespace Tests\Feature;

use anlutro\LaravelSettings\Facade as Setting;
use App\Facades\DivisionApi;
use App\Models\Area;
use App\Models\AtcActivity;
use App\Models\Endorsement;
use App\Models\Rating;
use App\Models\User;
use GuzzleHttp\Psr7\Response as GuzzleResponse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Response as ClientResponse;
use PHPUnit\Framework\Attributes\Test;
use Tests\Support\CreatesVisitors;
use Tests\TestCase;

class SyncEndorsementsTest extends TestCase
{
    use CreatesVisitors;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Setting::set('divisionApiEnabled', true);
        Setting::set('atcActivityBasedOnTotalHours', false);
    }

    /**
     * @param  array<int, array<string, mixed>>  $data
     */
    private function response(array $data): ClientResponse
    {
        return new ClientResponse(new GuzzleResponse(200, [], json_encode(['data' => $data])));
    }

    private function grantFacilityEndorsement(User $user, Rating $rating): void
    {
        $endorsement = Endorsement::factory()->create(['user_id' => $user->id, 'type' => 'FACILITY', 'revoked' => false, 'expired' => false]);
        $endorsement->ratings()->attach($rating->id);
    }

    #[Test]
    public function an_inactive_visitors_tier_endorsement_is_removed_and_an_active_ones_is_kept(): void
    {
        $area = Area::factory()->create();
        $rating = Rating::factory()->create(['name' => 'ZZTEST', 'vatsim_rating' => null, 'endorsement_type' => 'T1']);
        $rating->areas()->attach($area->id);

        $activeVisitor = $this->createVisitor($area);
        AtcActivity::create(['user_id' => $activeVisitor->id, 'area_id' => $area->id, 'hours' => 40, 'atc_active' => true]);
        $this->grantFacilityEndorsement($activeVisitor, $rating);
        $inactiveVisitor = $this->createVisitor($area);
        $this->grantFacilityEndorsement($inactiveVisitor, $rating);

        DivisionApi::shouldReceive('getTierEndorsements')->with(1)->andReturn($this->response([
            ['user_cid' => $activeVisitor->id, 'position' => 'ZZTEST'],
            ['user_cid' => $inactiveVisitor->id, 'position' => 'ZZTEST'],
        ]));
        DivisionApi::shouldReceive('getTierEndorsements')->with(2)->andReturn($this->response([]));
        DivisionApi::shouldReceive('revokeTierEndorsement')->once()->with('T1', $inactiveVisitor->id, 'ZZTEST')->andReturn($this->response([]));

        $this->artisan('sync:endorsements')->assertSuccessful();
    }
}
