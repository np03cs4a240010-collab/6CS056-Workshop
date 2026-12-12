<?php

namespace Tests\Feature\Api;

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_payload_creates_course_and_returns_201(): void
    {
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
        $this->assertDatabaseHas('courses', ['name' => 'Laravel Development']);
    }

    public function test_empty_payload_returns_422_validation_errors(): void
    {
        $response = $this->postJson('/api/courses', []);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'duration', 'fee', 'difficulty']);
    }

    public function test_update_returns_200_and_persists_changes(): void
    {
        $course = Course::create([
            'name' => 'Old Course',
            'description' => 'Old description',
            'duration' => 4,
            'fee' => 100,
            'difficulty' => 'Easy',
            'is_active' => true,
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
        $course = Course::create([
            'name' => 'Delete Course',
            'description' => null,
            'duration' => 5,
            'fee' => 50,
            'difficulty' => 'Easy',
            'is_active' => true,
        ]);

        $response = $this->deleteJson("/api/courses/{$course->id}");

        $response->assertNoContent();
        $this->assertModelMissing($course);
    }

    public function test_missing_course_returns_404(): void
    {
        $this->getJson('/api/courses/999999')->assertNotFound();
    }
}
