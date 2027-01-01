<?php

namespace Tests\Feature;

use App\Facades\DivisionApi;
use App\Helpers\VatsimRating;
use App\Models\ActivityLog;
use App\Models\Area;
use App\Models\Endorsement;
use App\Models\ExaminerEndorsement;
use App\Models\Rating;
use App\Models\User;
use App\Models\VisitingEndorsement;
use GuzzleHttp\Psr7\Response as GuzzleResponse;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ExaminerEndorsementTest extends TestCase
{
    use RefreshDatabase;

    /**
     * One endorsement per combination of type, revoked and expired.
     *
     * @return array<string, Endorsement>
     */
    private function createEndorsementFixtures(): array
    {
        $user = User::factory()->create();
        $rating = Rating::factory()->create();
        $fixtures = [];

        foreach ([ExaminerEndorsement::TYPE, VisitingEndorsement::TYPE, 'FACILITY'] as $type) {
            foreach ([false, true] as $revoked) {
                foreach ([false, true] as $expired) {
                    $endorsement = Endorsement::factory()->create([
                        'user_id' => $user->id,
                        'type' => $type,
                        'revoked' => $revoked,
                        'expired' => $expired,
                    ]);
                    $endorsement->ratings()->attach($rating->id);
                    $fixtures["{$type} revoked:" . (int) $revoked . ' expired:' . (int) $expired] = $endorsement;
                }
            }
        }

        return $fixtures;
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createExaminer(Area $area, array $attributes = []): User
    {
        $examiner = User::factory()->create();
        ExaminerEndorsement::factory()->create(['user_id' => $examiner->id, ...$attributes])->areas()->attach($area->id);

        return $examiner;
    }

    private function createDirector(): User
    {
        $director = User::factory()->create();
        $director->roleAssignments()->create(['role' => 'director', 'area_id' => null]);

        return $director;
    }

    #[Test]
    public function the_model_only_sees_examiner_endorsements(): void
    {
        $fixtures = $this->createEndorsementFixtures();

        $this->assertEqualsCanonicalizing(
            collect($fixtures)->filter(fn (Endorsement $endorsement): bool => $endorsement->type === ExaminerEndorsement::TYPE)->pluck('id')->all(),
            ExaminerEndorsement::pluck('id')->all()
        );
    }

    #[Test]
    public function is_current_agrees_with_the_current_scope(): void
    {
        $fixtures = $this->createEndorsementFixtures();

        $scoped = ExaminerEndorsement::current()->pluck('id')->all();

        foreach (ExaminerEndorsement::all() as $endorsement) {
            $this->assertSame(in_array($endorsement->id, $scoped), $endorsement->isCurrent(), "endorsement {$endorsement->id}");
        }
        $this->assertEquals([$fixtures['EXAMINER revoked:0 expired:0']->id], $scoped);
    }

    #[Test]
    public function covers_area_agrees_with_the_covering_area_scope(): void
    {
        [$coveredArea, $otherArea] = Area::factory()->count(2)->create()->all();
        $endorsement = ExaminerEndorsement::factory()->create();
        $endorsement->areas()->attach($coveredArea->id);

        $this->assertTrue($endorsement->coversArea($coveredArea));
        $this->assertFalse($endorsement->coversArea($otherArea));
        $this->assertEquals([$endorsement->id], ExaminerEndorsement::coveringArea($coveredArea)->pluck('id')->all());
        $this->assertEmpty(ExaminerEndorsement::coveringArea($otherArea)->pluck('id')->all());
    }

    #[Test]
    public function a_new_examiner_endorsement_gets_its_type_and_reads_the_shared_pivots(): void
    {
        $area = Area::factory()->create();
        $rating = Rating::factory()->create();
        $endorsement = ExaminerEndorsement::forceCreate(['user_id' => User::factory()->create()->id, 'valid_from' => now()]);
        $endorsement->areas()->attach($area->id);
        $endorsement->ratings()->attach($rating->id);

        $plain = Endorsement::find($endorsement->id);
        $this->assertSame(ExaminerEndorsement::TYPE, $plain->type);
        $this->assertTrue($plain->areas->contains('id', $area->id));
        $this->assertTrue($plain->ratings->contains('id', $rating->id));
        $this->assertSame((new Endorsement)->getMorphClass(), $endorsement->getMorphClass());
    }

    /**
     * @return array<string, array{VatsimRating, array<int, string>}>
     */
    public static function examinedRatingProvider(): array
    {
        return [
            'S1' => [VatsimRating::S1, ['S2', 'S3', 'C1', 'C3']],
            'S2' => [VatsimRating::S2, ['S2', 'S3', 'C1', 'C3']],
            'S3' => [VatsimRating::S3, ['S3', 'C1', 'C3']],
            'C1' => [VatsimRating::C1, ['C1', 'C3']],
            'C3' => [VatsimRating::C3, ['C3']],
        ];
    }

    /**
     * @param  array<int, string>  $expectedExaminers
     */
    #[Test]
    #[DataProvider('examinedRatingProvider')]
    public function examiners_examine_their_own_rating_and_every_one_below(VatsimRating $examined, array $expectedExaminers): void
    {
        $endorsementIds = [];
        foreach ([VatsimRating::S2, VatsimRating::S3, VatsimRating::C1, VatsimRating::C3] as $rating) {
            $endorsement = ExaminerEndorsement::factory()->create();
            $endorsement->ratings()->attach(Rating::factory()->create(['vatsim_rating' => $rating])->id);
            $endorsementIds[$rating->name] = $endorsement->id;
        }

        $this->assertEqualsCanonicalizing(
            array_values(array_intersect_key($endorsementIds, array_flip($expectedExaminers))),
            ExaminerEndorsement::canExamine($examined)->pluck('id')->all()
        );
    }

    #[Test]
    public function an_endorsement_without_a_vatsim_rating_examines_nothing(): void
    {
        ExaminerEndorsement::factory()->create();
        ExaminerEndorsement::factory()->create()->ratings()->attach(Rating::factory()->create(['vatsim_rating' => null])->id);

        $this->assertSame(0, ExaminerEndorsement::canExamine(VatsimRating::S1)->count());
    }

    #[Test]
    public function a_user_is_an_examiner_in_the_areas_of_their_current_endorsement(): void
    {
        $area = Area::factory()->create();
        $examiner = $this->createExaminer($area);

        $this->assertTrue($examiner->isExaminer());
        $this->assertTrue($examiner->isExaminer($area));
        $this->assertFalse($examiner->isExaminer(Area::factory()->create()));
    }

    #[Test]
    public function other_revoked_and_expired_endorsements_do_not_make_an_examiner(): void
    {
        $area = Area::factory()->create();
        $visitor = User::factory()->create();
        VisitingEndorsement::factory()->create(['user_id' => $visitor->id])->areas()->attach($area->id);

        $this->assertFalse($visitor->isExaminer($area));
        $this->assertFalse($this->createExaminer($area, ['revoked' => true])->isExaminer());
        $this->assertFalse($this->createExaminer($area, ['expired' => true])->isExaminer($area));
    }

    #[Test]
    public function storing_an_examiner_endorsement_creates_it_through_the_model(): void
    {
        $area = Area::factory()->create();
        $rating = Rating::factory()->create();
        $user = User::factory()->create();

        $this->actingAs($this->createDirector())
            ->post(route('endorsements.store'), [
                'endorsementType' => ExaminerEndorsement::TYPE,
                'user' => $user->id,
                'ratingGRP' => $rating->id,
                'areas' => [$area->id],
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $endorsement = ExaminerEndorsement::where('user_id', $user->id)->sole();
        $this->assertTrue($endorsement->isCurrent());
        $this->assertEquals([$rating->id], $endorsement->ratings->pluck('id')->all());
        $this->assertTrue($user->isExaminer($area));
        $this->assertTrue(ActivityLog::where('subject_type', Endorsement::class)->where('subject_id', $endorsement->id)->exists());
    }

    #[Test]
    public function storing_a_second_current_examiner_endorsement_is_refused(): void
    {
        $examiner = $this->createExaminer(Area::factory()->create());

        $this->actingAs($this->createDirector())
            ->post(route('endorsements.store'), [
                'endorsementType' => ExaminerEndorsement::TYPE,
                'user' => $examiner->id,
                'ratingGRP' => Rating::factory()->create()->id,
                'areas' => [Area::factory()->create()->id],
            ])
            ->assertSessionHasErrors();

        $this->assertSame(1, ExaminerEndorsement::where('user_id', $examiner->id)->count());
    }

    #[Test]
    public function a_refusal_from_the_division_api_leaves_no_endorsement_behind(): void
    {
        $user = User::factory()->create();
        DivisionApi::shouldReceive('getName')->andReturn('VATEUD');
        DivisionApi::shouldReceive('assignExaminer')->once()->andReturn(
            new Response(new GuzzleResponse(422, ['Content-Type' => 'application/json'], json_encode(['message' => 'Not eligible.'])))
        );

        $this->actingAs($this->createDirector())
            ->post(route('endorsements.store'), [
                'endorsementType' => ExaminerEndorsement::TYPE,
                'user' => $user->id,
                'ratingGRP' => Rating::factory()->create()->id,
                'areas' => [Area::factory()->create()->id],
            ])
            ->assertSessionHasErrors(['user' => 'Request failed due to error in VATEUD API: Not eligible.']);

        $this->assertSame(0, ExaminerEndorsement::count());
        $this->assertFalse(ActivityLog::where('subject_type', Endorsement::class)->exists());
    }

    #[Test]
    public function a_failed_local_write_never_reaches_the_division_api(): void
    {
        $user = User::factory()->create();
        $director = $this->createDirector();
        $rating = Rating::factory()->create();
        $area = Area::factory()->create();
        DivisionApi::shouldReceive('assignExaminer')->never();
        DB::listen(function (QueryExecuted $query): void {
            if (str_contains($query->sql, 'insert into "area_endorsement"')) {
                throw new \RuntimeException('Could not write the areas');
            }
        });

        $this->actingAs($director)
            ->post(route('endorsements.store'), [
                'endorsementType' => ExaminerEndorsement::TYPE,
                'user' => $user->id,
                'ratingGRP' => $rating->id,
                'areas' => [$area->id],
            ])
            ->assertServerError();

        $this->assertSame(0, ExaminerEndorsement::count());
    }

    #[Test]
    public function the_examiner_list_shows_current_examiner_endorsements_only(): void
    {
        $fixtures = $this->createEndorsementFixtures();

        $this->actingAs($this->createDirector())
            ->get(route('endorsements.examiners'))
            ->assertOk()
            ->assertViewHas('endorsements', fn (Collection $endorsements): bool => $endorsements->pluck('id')->all() === [
                $fixtures['EXAMINER revoked:0 expired:0']->id,
            ]);
    }
}
