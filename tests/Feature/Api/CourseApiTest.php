<?php

namespace Tests\Feature\Api;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_payload_creates_course_and_returns_201(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->postJson('/api/courses', [
            'name' => 'Laravel Development',
            'description' => 'MVC and APIs',
            'duration' => 12,
            'fee' => 250.50,
            'difficulty' => 'Medium',
            'is_active' => true,
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('data.name', 'Laravel Development')
            ->assertJsonPath('data.difficulty', 'Medium');
        $this->assertDatabaseHas('courses', [
            'name' => 'Laravel Development',
            'user_id' => $user->id,
        ]);
    }

    public function test_empty_payload_returns_422_validation_errors(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->postJson('/api/courses', []);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'duration', 'fee', 'difficulty']);
    }

    public function test_update_returns_200_and_persists_changes(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $course = Course::factory()->for($user)->create([
            'name' => 'Old Course',
        ]);

        $response = $this->putJson("/api/courses/{$course->id}", [
            'name' => 'Advanced Laravel',
            'description' => 'New description',
            'duration' => 16,
            'fee' => 500,
            'difficulty' => 'Hard',
            'is_active' => false,
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('data.name', 'Advanced Laravel')
            ->assertJsonPath('data.is_active', false);
        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Advanced Laravel',
            'is_active' => false,
        ]);
    }

    public function test_destroy_returns_204_and_removes_course(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $course = Course::factory()->for($user)->create();

        $response = $this->deleteJson("/api/courses/{$course->id}");

        $response->assertNoContent();
        $this->assertModelMissing($course);
    }

    public function test_missing_course_returns_404(): void
    {
        $this->actingAs(User::factory()->create());

        $this->getJson('/api/courses/999999')->assertNotFound();
    }

    public function test_regular_user_cannot_access_another_users_course(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $course = Course::factory()->for($owner)->create();

        $this->actingAs($otherUser)
            ->getJson("/api/courses/{$course->id}")
            ->assertForbidden();
    }

    public function test_course_api_requires_authentication(): void
    {
        $this->getJson('/api/courses')->assertUnauthorized();
    }
}
