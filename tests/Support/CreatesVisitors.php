<?php

namespace Tests\Support;

use App\Helpers\VatsimRating;
use App\Models\Area;
use App\Models\Endorsement;
use App\Models\User;

/**
 * Helpers for creating Visitors: rated controllers outside the division
 * with a Visiting endorsement for one or more areas.
 */
trait CreatesVisitors
{
    /**
     * @param  Area|iterable<Area>  $areas
     * @param  array<string, mixed>  $userAttributes
     * @param  array<string, mixed>  $endorsementAttributes
     */
    private function createVisitor(Area|iterable $areas, array $userAttributes = [], array $endorsementAttributes = []): User
    {
        $visitor = User::factory()->create(['rating' => VatsimRating::C1, 'division' => 'ZZZZ', ...$userAttributes]);
        $this->grantVisitingEndorsement($visitor, $areas, $endorsementAttributes);

        return $visitor;
    }

    /**
     * @param  Area|iterable<Area>  $areas
     * @param  array<string, mixed>  $endorsementAttributes
     */
    private function grantVisitingEndorsement(User $user, Area|iterable $areas, array $endorsementAttributes = []): Endorsement
    {
        $endorsement = Endorsement::factory()->create(['type' => 'VISITING', 'user_id' => $user->id, ...$endorsementAttributes]);
        $endorsement->areas()->attach(collect($areas instanceof Area ? [$areas] : $areas)->pluck('id'));

        return $endorsement;
    }
}
