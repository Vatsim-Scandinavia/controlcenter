<?php

namespace Tests\Feature;

use App\Models\Area;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\Support\CreatesVisitors;
use Tests\TestCase;

class UserIsVisitingTest extends TestCase
{
    use CreatesVisitors;
    use RefreshDatabase;

    #[Test]
    public function a_user_with_a_current_visiting_endorsement_is_visiting(): void
    {
        $visitor = $this->createVisitor(Area::factory()->create());

        $this->assertTrue($visitor->isVisiting());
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
        $this->assertFalse($expired->isVisiting());
    }
}
