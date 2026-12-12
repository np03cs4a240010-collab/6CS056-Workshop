<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Workshop5SearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_course_search_is_limited_to_regular_user_courses(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        Course::factory()->for($owner)->create(['name' => 'Laravel Basics']);
        Course::factory()->for($other)->create(['name' => 'Laravel Advanced']);

        $this->actingAs($owner)
            ->getJson('/courses/search?search=Laravel')
            ->assertOk()
            ->assertJsonCount(1, 'courses')
            ->assertJsonPath('courses.0.name', 'Laravel Basics');
    }

    public function test_admin_course_search_returns_every_matching_course(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create();
        $other = User::factory()->create();
        Course::factory()->for($owner)->create(['name' => 'Laravel Basics']);
        Course::factory()->for($other)->create(['name' => 'Laravel Advanced']);

        $this->actingAs($admin)
            ->getJson('/courses/search?search=Laravel')
            ->assertOk()
            ->assertJsonCount(2, 'courses');
    }

    public function test_student_index_does_not_return_student_rows(): void
    {
        $user = User::factory()->create();
        Student::create([
            'name' => 'Fetch Student',
            'email' => 'fetch@example.com',
            'phone' => '9800000000',
        ]);

        $this->actingAs($user)
            ->get('/students')
            ->assertOk()
            ->assertDontSee('Fetch Student');
    }

    public function test_student_data_supports_search_and_pagination(): void
    {
        $user = User::factory()->create();

        for ($index = 1; $index <= 12; $index++) {
            Student::create([
                'name' => "John {$index}",
                'email' => "john{$index}@example.com",
                'phone' => "9800000{$index}",
            ]);
        }

        $this->actingAs($user)
            ->getJson('/students/data?search=john&page=1')
            ->assertOk()
            ->assertJsonCount(10, 'students')
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 2)
            ->assertJsonPath('total', 12);
    }

    public function test_student_data_supports_second_page_and_no_results(): void
    {
        $user = User::factory()->create();

        for ($index = 1; $index <= 11; $index++) {
            Student::create([
                'name' => "Student {$index}",
                'email' => "student{$index}@example.com",
                'phone' => "9700000{$index}",
            ]);
        }

        $this->actingAs($user)
            ->getJson('/students/data?page=2')
            ->assertOk()
            ->assertJsonCount(1, 'students')
            ->assertJsonPath('current_page', 2)
            ->assertJsonPath('last_page', 2);

        $this->actingAs($user)
            ->getJson('/students/data?search=does-not-exist')
            ->assertOk()
            ->assertJsonCount(0, 'students')
            ->assertJsonPath('last_page', 1);
    }

    public function test_search_data_routes_require_authentication(): void
    {
        $this->get('/courses/search?search=Laravel')
            ->assertRedirect(route('login'));

        $this->get('/students/data?page=1')
            ->assertRedirect(route('login'));
    }
}
