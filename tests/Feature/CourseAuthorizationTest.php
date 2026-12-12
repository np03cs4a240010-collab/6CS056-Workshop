<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_course_list_shows_only_owner_courses_to_regular_user(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $ownCourse = Course::factory()->for($owner)->create();
        $otherCourse = Course::factory()->for($other)->create();

        $this->actingAs($owner)
            ->get('/courses')
            ->assertOk()
            ->assertDontSee($ownCourse->name);

        $this->actingAs($owner)
            ->getJson('/courses/search')
            ->assertOk()
            ->assertJsonFragment(['id' => $ownCourse->id])
            ->assertJsonMissing(['id' => $otherCourse->id]);
    }

    public function test_admin_sees_all_courses(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create();
        $course = Course::factory()->for($owner)->create();

        $this->actingAs($admin)
            ->get('/courses/search')
            ->assertOk()
            ->assertJsonFragment(['id' => $course->id]);
    }

    public function test_regular_user_cannot_view_another_users_course(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $course = Course::factory()->for($owner)->create();

        $this->actingAs($other)
            ->get("/courses/{$course->id}")
            ->assertForbidden();
    }

    public function test_admin_can_view_another_users_course(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create();
        $course = Course::factory()->for($owner)->create();

        $this->actingAs($admin)
            ->get("/courses/{$course->id}")
            ->assertOk();
    }

    public function test_create_sets_authenticated_user_as_owner(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/courses', [
            'name' => 'Owned Course',
            'description' => 'Owner test',
            'duration' => 8,
            'fee' => 300,
            'difficulty' => 'Medium',
            'is_active' => 1,
        ]);

        $response->assertRedirect(route('courses.index'));
        $this->assertDatabaseHas('courses', [
            'name' => 'Owned Course',
            'user_id' => $user->id,
        ]);
    }

    public function test_regular_user_cannot_edit_delete_another_users_course(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $course = Course::factory()->for($owner)->create();

        $this->actingAs($other)
            ->get("/courses/{$course->id}/edit")
            ->assertForbidden();

        $this->actingAs($other)
            ->delete("/courses/{$course->id}")
            ->assertForbidden();

    }
}
