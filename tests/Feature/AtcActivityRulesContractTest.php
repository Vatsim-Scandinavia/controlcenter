<?php

namespace Tests\Feature;

use anlutro\LaravelSettings\Facade as Setting;
use App\Helpers\TrainingStatus;
use App\Helpers\VatsimRating;
use App\Models\Area;
use App\Models\AtcActivity;
use App\Models\Rating;
use App\Models\Training;
use App\Models\User;
use App\Services\AtcActivityService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\Support\CreatesVisitors;
use Tests\TestCase;

/**
 * The PHP predicates in AtcActivityService and their query constraints must
 * agree, as lists use the constraints and single checks use the predicates.
 */
class AtcActivityRulesContractTest extends TestCase
{
    use CreatesVisitors;
    use RefreshDatabase;

    private Area $areaA;

    private Area $areaB;

    /**
     * @var array<string, User>
     */
    private array $users = [];

    /**
     * @return array<string, array{string, bool}>
     */
    public static function modeProvider(): array
    {
        return [
            'division, per area' => ['division', false],
            'division, total hours' => ['division', true],
            'subdivision, per area' => ['subdivision', false],
            'subdivision, total hours' => ['subdivision', true],
        ];
    }

    private function configure(string $appMode, bool $basedOnTotalHours): void
    {
        Config::set('app.mode', $appMode);
        Config::set('app.owner_code', $appMode === 'division' ? 'VATSCA' : 'SCA');
        Setting::set('trainingSubDivisions', 'SCA,ABC');
        Setting::set('atcActivityBasedOnTotalHours', $basedOnTotalHours);
        // A string, as the settings table returns it
        Setting::set('atcActivityRequirement', '10');
    }

    private function createMember(string $name, string $subdivision = 'SCA'): User
    {
        return $this->users[$name] = User::factory()->create([
            'rating' => VatsimRating::C1,
            'division' => config('app.mode') === 'division' ? 'VATSCA' : 'EUD',
            'subdivision' => $subdivision,
        ]);
    }

    private function createOutsider(string $name): User
    {
        return $this->users[$name] = User::factory()->create(['rating' => VatsimRating::C1, 'division' => 'ZZZZ', 'subdivision' => 'XYZ']);
    }

    /**
     * @param  array<string, mixed>  $endorsementAttributes
     */
    private function createVisitorNamed(string $name, Area $area, array $endorsementAttributes = []): User
    {
        $visitor = $this->createOutsider($name);
        $this->grantVisitingEndorsement($visitor, $area, $endorsementAttributes);

        return $visitor;
    }

    private function activity(User $user, Area $area, bool $active, float $hours, ?string $graceUntil = null): void
    {
        AtcActivity::create([
            'user_id' => $user->id,
            'area_id' => $area->id,
            'atc_active' => $active,
            'hours' => $hours,
            'grace_until' => $graceUntil === null ? null : now()->modify($graceUntil),
        ]);
    }

    private function training(User $user, TrainingStatus $status, int $type = 1, bool $facility = false): void
    {
        $training = Training::factory()->create([
            'user_id' => $user->id,
            'area_id' => $this->areaA->id,
            'status' => $status,
            'type' => $type,
            'closed_at' => $status === TrainingStatus::COMPLETED ? now()->subDay() : null,
        ]);
        $training->ratings()->attach(Rating::factory()->create(['vatsim_rating' => $facility ? null : VatsimRating::S2->value])->id);
    }

    private function createFixtures(): void
    {
        $this->areaA = Area::factory()->create();
        $this->areaB = Area::factory()->create();
        $a = $this->areaA;
        $b = $this->areaB;

        $this->activity($this->createMember('member with hours'), $a, true, 20);
        $this->activity($this->createMember('member with too few hours'), $a, true, 2);
        $this->activity($this->createMember('member in grace'), $a, true, 2, '+1 month');
        $this->activity($this->createMember('member whose grace ended'), $a, true, 2, '-1 day');
        $this->activity($this->createMember('deactivated member'), $a, false, 20);
        $this->activity($this->createMember('member of an accepted subdivision', 'ABC'), $b, true, 20);
        $this->activity($this->createOutsider('member who left'), $a, true, 20);

        $this->activity($this->createVisitorNamed('visitor with hours', $a), $a, true, 20);
        $this->activity($this->createVisitorNamed('visitor in grace', $a), $a, true, 0, '+1 month');
        $visitor = $this->createVisitorNamed('visitor active only outside endorsed area', $a);
        $this->activity($visitor, $a, false, 0);
        $this->activity($visitor, $b, true, 20, '+1 month');
        $visitor = $this->createVisitorNamed('visitor with hours outside endorsed area', $a);
        $this->activity($visitor, $a, true, 2);
        $this->activity($visitor, $b, true, 20);
        $this->activity($this->createVisitorNamed('visitor whose endorsement expired', $a, ['expired' => true]), $a, true, 20);
        $this->activity($this->createVisitorNamed('visitor whose endorsement was revoked', $a, ['revoked' => true]), $a, true, 20);
        $this->createVisitorNamed('visitor without activity', $a);

        $this->training($this->createOutsider('trainee'), TrainingStatus::PRE_TRAINING);
        $this->training($this->createOutsider('queued trainee'), TrainingStatus::IN_QUEUE);
        $this->training($this->createOutsider('recently completed'), TrainingStatus::COMPLETED);
        $this->training($this->createOutsider('recently completed facility'), TrainingStatus::COMPLETED, facility: true);
        $this->training($this->createOutsider('recently completed refresher'), TrainingStatus::COMPLETED, type: 2);
    }

    #[Test]
    #[DataProvider('modeProvider')]
    public function is_atc_active_agrees_with_where_atc_active(string $appMode, bool $basedOnTotalHours): void
    {
        $this->configure($appMode, $basedOnTotalHours);
        $this->createFixtures();
        $service = app(AtcActivityService::class);

        foreach ([null, $this->areaA, $this->areaB] as $area) {
            $scoped = $service->whereAtcActive(User::query(), $area)->pluck('id')->all();

            foreach ($this->users as $name => $user) {
                $this->assertSame(
                    in_array($user->id, $scoped),
                    $service->isAtcActive($user->fresh(), $area),
                    $name . ' in ' . ($area === null ? 'any area' : 'area ' . $area->id)
                );
            }
        }
    }

    #[Test]
    #[DataProvider('modeProvider')]
    public function is_allowed_to_control_online_agrees_with_where_allowed_to_control_online(string $appMode, bool $basedOnTotalHours): void
    {
        $this->configure($appMode, $basedOnTotalHours);
        $this->createFixtures();
        $service = app(AtcActivityService::class);

        $scoped = $service->whereAllowedToControlOnline(User::query())->pluck('id')->all();

        foreach ($this->users as $name => $user) {
            $this->assertSame(in_array($user->id, $scoped), $service->isAllowedToControlOnline($user->fresh()), $name);
        }
    }

    #[Test]
    #[DataProvider('modeProvider')]
    public function counted_activity_agrees_with_where_counted(string $appMode, bool $basedOnTotalHours): void
    {
        $this->configure($appMode, $basedOnTotalHours);
        $this->createFixtures();
        $service = app(AtcActivityService::class);

        $scoped = $service->whereCounted(AtcActivity::query())->pluck('id')->all();

        foreach ($this->users as $name => $user) {
            $user = $user->fresh();
            $this->assertEqualsCanonicalizing(
                $user->atcActivity->pluck('id')->intersect($scoped)->values()->all(),
                $service->countedActivity($user)->pluck('id')->all(),
                $name
            );
        }
    }

    #[Test]
    #[DataProvider('modeProvider')]
    public function counts_in_agrees_with_where_counts_in(string $appMode, bool $basedOnTotalHours): void
    {
        $this->configure($appMode, $basedOnTotalHours);
        $this->createFixtures();
        $service = app(AtcActivityService::class);

        foreach ([null, $this->areaA, $this->areaB] as $area) {
            $scoped = $service->whereCountsIn(User::query(), $area)->pluck('id')->all();

            foreach ($this->users as $name => $user) {
                $user = $user->fresh();
                $expected = $area === null ? $user->isInDivision() || $user->isVisiting() : $service->countsIn($user, $area);

                $this->assertSame(in_array($user->id, $scoped), $expected, $name . ' in ' . ($area === null ? 'any area' : 'area ' . $area->id));
            }
        }
    }

    /**
     * Pins the fixtures to the expected answers, so the agreement tests
     * above cannot pass by both sides being wrong the same way.
     *
     * @return array<string, array{bool, string, array<int, string>}>
     */
    public static function expectedActiveProvider(): array
    {
        $alwaysActive = ['member with hours', 'member in grace', 'member of an accepted subdivision', 'visitor with hours', 'visitor in grace'];

        return [
            'per area, any area' => [false, 'any', [...$alwaysActive, 'member with too few hours', 'member whose grace ended', 'visitor with hours outside endorsed area']],
            'per area, area A' => [false, 'A', ['member with hours', 'member in grace', 'visitor with hours', 'visitor in grace', 'member with too few hours', 'member whose grace ended', 'visitor with hours outside endorsed area']],
            'per area, area B' => [false, 'B', ['member of an accepted subdivision']],
            'total hours, any area' => [true, 'any', $alwaysActive],
            'total hours, area B' => [true, 'B', ['member with hours', 'member in grace', 'member of an accepted subdivision']],
        ];
    }

    /**
     * @param  array<int, string>  $expectedActive
     */
    #[Test]
    #[DataProvider('expectedActiveProvider')]
    public function the_fixtures_are_active_where_expected(bool $basedOnTotalHours, string $areaName, array $expectedActive): void
    {
        $this->configure('subdivision', $basedOnTotalHours);
        $this->createFixtures();
        $area = ['any' => null, 'A' => $this->areaA, 'B' => $this->areaB][$areaName];

        $active = app(AtcActivityService::class)->whereAtcActive(User::query(), $area)->pluck('id')->all();

        $this->assertEqualsCanonicalizing(
            $expectedActive,
            collect($this->users)->filter(fn (User $user): bool => in_array($user->id, $active))->keys()->all()
        );
    }

    #[Test]
    public function the_fixtures_are_allowed_to_control_where_expected(): void
    {
        $this->configure('subdivision', false);
        $this->createFixtures();

        $allowed = app(AtcActivityService::class)->whereAllowedToControlOnline(User::query())->pluck('id')->all();

        $this->assertEqualsCanonicalizing(
            [
                'member with hours', 'member with too few hours', 'member in grace', 'member whose grace ended',
                'member of an accepted subdivision', 'visitor with hours', 'visitor in grace',
                'visitor with hours outside endorsed area', 'visitor active only outside endorsed area', 'visitor without activity',
                'trainee', 'recently completed',
            ],
            collect($this->users)->filter(fn (User $user): bool => in_array($user->id, $allowed))->keys()->all()
        );
    }
}
