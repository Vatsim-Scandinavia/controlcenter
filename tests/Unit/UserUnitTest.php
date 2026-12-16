<?php

namespace Tests\Unit;

use App\Exceptions\PolicyMissingException;
use App\Models\Area;
use App\Models\AtcActivity;
use App\Models\Training;
use App\Models\User;
use App\Services\AtcActivityService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class UserUnitTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    private $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create(['id' => 10000000]);
    }

    #[Test]
    public function user_can_have_a_first_name()
    {
        $name = $this->faker->firstName;
        $this->user->first_name = $name;

        $this->assertEquals($name, $this->user->first_name);
    }

    #[Test]
    public function user_can_have_a_last_name()
    {
        $name = $this->faker->lastName;
        $this->user->last_name = $name;

        $this->assertEquals($name, $this->user->last_name);
    }

    #[Test]
    public function user_can_have_full_name()
    {
        $firstName = $this->faker->firstName;
        $lastName = $this->faker->lastName;
        $name = $firstName . ' ' . $lastName;

        $user = $this->user;
        $user->first_name = $firstName;
        $user->last_name = $lastName;

        $this->assertEquals($name, $this->user->name);
    }

    #[Test]
    public function user_can_have_trainings_they_can_access()
    {
        $training = Training::factory()->create(['user_id' => $this->user->id]);

        $this->user->can('view', $training)
            ? $this->assertTrue($this->user->viewableModels('\App\Models\Training')->contains($training))
            : $this->assertFalse($this->user->viewableModels('\App\Models\Training')->contains($training));
    }

    #[Test]
    public function trainings_can_exist_with_out_user_being_able_to_see_them()
    {
        $otherUser = User::factory()->create(['id' => ($this->user->id + 1)]);
        $training = Training::factory()->create(['user_id' => $otherUser->id]);

        $this->user->can('view', $training)
            ? $this->assertTrue($this->user->viewableModels('\App\Models\Training')->contains($training))
            : $this->assertFalse($this->user->viewableModels('\App\Models\Training')->contains($training));
    }

    #[Test]
    public function an_exception_is_thrown_if_a_policy_does_not_exist_for_class()
    {
        $this->expectException(PolicyMissingException::class);

        $this->user->viewableModels('\App\Test');
    }

    #[Test]
    public function active_in_area_returns_users_with_activity_data(): void
    {
        $area = Area::factory()->create();
        $activity = AtcActivity::create([
            'user_id' => $this->user->id,
            'area_id' => $area->id,
            'hours' => 10,
            'hours_in_period' => 5.5,
            'last_online' => now(),
            'atc_active' => true,
        ]);

        $users = app(AtcActivityService::class)->activeInArea($area);

        $this->assertTrue($users->contains($this->user));

        $retrievedUser = $users->find($this->user->id);
        $this->assertEquals(5.5, $retrievedUser->hours_in_period);
        $this->assertNotNull($retrievedUser->last_online);
    }

    #[Test]
    public function accessible_areas_returns_no_access_for_unknown_permission(): void
    {
        $scope = $this->user->accessibleAreasForPermission('non-existent-permission');

        $this->assertFalse($scope->hasAccess());
        $this->assertFalse($scope->isGlobal);
    }

    #[Test]
    public function accessible_areas_returns_global_for_null_area_assignment(): void
    {
        $this->user->roleAssignments()->create(['role' => 'admin', 'area_id' => null]);

        $scope = $this->user->accessibleAreasForPermission('training.statistics.view');

        $this->assertTrue($scope->isGlobal);
        $this->assertTrue($scope->hasAccess());
    }

    #[Test]
    public function accessible_areas_returns_single_area_for_single_area_assignment(): void
    {
        $area = Area::factory()->create();
        $this->user->roleAssignments()->create(['role' => 'moderator', 'area_id' => $area->id]);

        $scope = $this->user->accessibleAreasForPermission('training.statistics.view');

        $this->assertFalse($scope->isGlobal);
        $this->assertTrue($scope->hasAccess());
        $this->assertCount(1, $scope->areas);
        $this->assertTrue($scope->areas->contains('id', $area->id));
    }

    #[Test]
    public function accessible_areas_returns_all_areas_for_multiple_area_assignments(): void
    {
        $area1 = Area::factory()->create();
        $area2 = Area::factory()->create();
        $this->user->roleAssignments()->create(['role' => 'moderator', 'area_id' => $area1->id]);
        $this->user->roleAssignments()->create(['role' => 'moderator', 'area_id' => $area2->id]);

        $scope = $this->user->accessibleAreasForPermission('training.statistics.view');

        $this->assertFalse($scope->isGlobal);
        $this->assertCount(2, $scope->areas);
        $this->assertTrue($scope->areas->contains('id', $area1->id));
        $this->assertTrue($scope->areas->contains('id', $area2->id));
    }
}
