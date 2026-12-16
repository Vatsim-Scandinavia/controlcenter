<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Area;
use App\Models\Endorsement;
use App\Models\Rating;
use App\Models\User;
use App\Models\VisitingEndorsement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\Support\CreatesVisitors;
use Tests\TestCase;

class VisitingEndorsementTest extends TestCase
{
    use CreatesVisitors;
    use RefreshDatabase;

    /**
     * One endorsement per combination of type, revoked and expired.
     *
     * @return array<string, Endorsement>
     */
    private function createEndorsementFixtures(): array
    {
        $user = User::factory()->create();
        $fixtures = [];

        foreach ([VisitingEndorsement::TYPE, 'FACILITY', 'EXAMINER'] as $type) {
            foreach ([false, true] as $revoked) {
                foreach ([false, true] as $expired) {
                    $fixtures["{$type} revoked:" . (int) $revoked . ' expired:' . (int) $expired] = Endorsement::factory()->create([
                        'user_id' => $user->id,
                        'type' => $type,
                        'revoked' => $revoked,
                        'expired' => $expired,
                    ]);
                }
            }
        }

        return $fixtures;
    }

    #[Test]
    public function the_model_only_sees_visiting_endorsements(): void
    {
        $fixtures = $this->createEndorsementFixtures();

        $this->assertEqualsCanonicalizing(
            collect($fixtures)->filter(fn (Endorsement $endorsement): bool => $endorsement->type === VisitingEndorsement::TYPE)->pluck('id')->all(),
            VisitingEndorsement::pluck('id')->all()
        );
    }

    #[Test]
    public function is_current_agrees_with_the_current_scope(): void
    {
        $fixtures = $this->createEndorsementFixtures();

        $scoped = VisitingEndorsement::current()->pluck('id')->all();

        foreach (VisitingEndorsement::all() as $endorsement) {
            $this->assertSame(in_array($endorsement->id, $scoped), $endorsement->isCurrent(), "endorsement {$endorsement->id}");
        }
        $this->assertEquals([$fixtures['VISITING revoked:0 expired:0']->id], $scoped);
    }

    #[Test]
    public function the_unrevoked_scope_keeps_expired_visiting_endorsements(): void
    {
        $fixtures = $this->createEndorsementFixtures();

        $this->assertEqualsCanonicalizing(
            [$fixtures['VISITING revoked:0 expired:0']->id, $fixtures['VISITING revoked:0 expired:1']->id],
            VisitingEndorsement::unrevoked()->pluck('id')->all()
        );
    }

    #[Test]
    public function a_new_visiting_endorsement_gets_its_type_and_reads_the_shared_pivots(): void
    {
        $area = Area::factory()->create();
        $endorsement = VisitingEndorsement::forceCreate(['user_id' => User::factory()->create()->id, 'valid_from' => now()]);
        $endorsement->areas()->attach($area->id);

        $this->assertSame(VisitingEndorsement::TYPE, Endorsement::find($endorsement->id)->type);
        $this->assertTrue($endorsement->fresh()->coversArea($area));
        $this->assertTrue(Endorsement::find($endorsement->id)->areas->contains('id', $area->id));
        $this->assertSame((new Endorsement)->getMorphClass(), $endorsement->getMorphClass());
    }

    #[Test]
    public function a_user_with_a_current_visiting_endorsement_is_visiting(): void
    {
        $area = Area::factory()->create();
        $visitor = $this->createVisitor($area);

        $this->assertTrue($visitor->isVisiting());
        $this->assertTrue($visitor->isVisiting($area));
        $this->assertFalse($visitor->isVisiting(Area::factory()->create()));
    }

    #[Test]
    public function a_user_without_a_visiting_endorsement_is_not_visiting(): void
    {
        $this->assertFalse(User::factory()->create()->isVisiting());
    }

    #[Test]
    public function a_revoked_or_expired_visiting_endorsement_does_not_count(): void
    {
        $area = Area::factory()->create();
        $revoked = $this->createVisitor($area, endorsementAttributes: ['revoked' => true]);
        $expired = $this->createVisitor($area, endorsementAttributes: ['expired' => true]);

        $this->assertFalse($revoked->isVisiting());
        $this->assertFalse($expired->isVisiting($area));
    }

    #[Test]
    public function the_factory_makes_current_visiting_endorsements(): void
    {
        $endorsement = VisitingEndorsement::factory()->create();

        $this->assertSame(VisitingEndorsement::TYPE, Endorsement::find($endorsement->id)->type);
        $this->assertTrue($endorsement->fresh()->isCurrent());
    }

    #[Test]
    public function a_user_with_two_visiting_endorsements_is_visiting_in_both_areas(): void
    {
        [$firstArea, $secondArea, $otherArea] = Area::factory()->count(3)->create()->all();
        $visitor = $this->createVisitor($firstArea);
        $this->grantVisitingEndorsement($visitor, $secondArea);
        $visitor = $visitor->fresh();

        $this->assertTrue($visitor->isVisiting($firstArea));
        $this->assertTrue($visitor->isVisiting($secondArea));
        $this->assertFalse($visitor->isVisiting($otherArea));
    }

    private function createDirector(): User
    {
        $director = User::factory()->create();
        $director->roleAssignments()->create(['role' => 'director', 'area_id' => null]);

        return $director;
    }

    #[Test]
    public function storing_a_visiting_endorsement_creates_it_through_the_model(): void
    {
        $area = Area::factory()->create();
        $rating = Rating::factory()->create();
        $user = User::factory()->create();

        $this->actingAs($this->createDirector())
            ->post(route('endorsements.store'), [
                'endorsementType' => VisitingEndorsement::TYPE,
                'user' => $user->id,
                'ratingGRP' => $rating->id,
                'areas' => [$area->id],
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $endorsement = VisitingEndorsement::where('user_id', $user->id)->sole();
        $this->assertTrue($endorsement->isCurrent());
        $this->assertTrue($endorsement->coversArea($area));
        $this->assertEquals([$rating->id], $endorsement->ratings->pluck('id')->all());
        $this->assertTrue($user->fresh()->isVisiting($area));
        $this->assertTrue(ActivityLog::where('subject_type', Endorsement::class)->where('subject_id', $endorsement->id)->exists());
    }

    #[Test]
    public function storing_a_second_current_visiting_endorsement_is_refused(): void
    {
        $area = Area::factory()->create();
        $visitor = $this->createVisitor($area);

        $this->actingAs($this->createDirector())
            ->post(route('endorsements.store'), [
                'endorsementType' => VisitingEndorsement::TYPE,
                'user' => $visitor->id,
                'ratingGRP' => Rating::factory()->create()->id,
                'areas' => [Area::factory()->create()->id],
            ])
            ->assertSessionHasErrors();

        $this->assertSame(1, VisitingEndorsement::where('user_id', $visitor->id)->count());
    }

    #[Test]
    public function the_visiting_list_shows_unrevoked_visiting_endorsements_only(): void
    {
        $fixtures = $this->createEndorsementFixtures();
        $rating = Rating::factory()->create();
        foreach ($fixtures as $endorsement) {
            $endorsement->ratings()->attach($rating->id);
        }

        $this->actingAs($this->createDirector())
            ->get(route('endorsements.visiting'))
            ->assertOk()
            ->assertViewHas('endorsements', fn ($endorsements): bool => collect($endorsements)->pluck('id')->sort()->values()->all() === collect([
                $fixtures['VISITING revoked:0 expired:0']->id,
                $fixtures['VISITING revoked:0 expired:1']->id,
            ])->sort()->values()->all());
    }
}
