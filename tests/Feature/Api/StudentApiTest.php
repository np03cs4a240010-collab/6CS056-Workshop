<?php

namespace Tests\Feature\Api;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_payload_creates_student_and_returns_201(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->postJson('/api/students', [
            'name' => 'Aisha Khan',
            'email' => 'aisha@example.com',
            'phone' => '9800000000',
            'address' => 'Kathmandu',
            'date_of_birth' => '2000-01-15',
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('data.name', 'Aisha Khan')
            ->assertJsonPath('data.email', 'aisha@example.com');
        $this->assertDatabaseHas('students', ['email' => 'aisha@example.com']);
    }

    public function test_empty_payload_returns_422_validation_errors(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->postJson('/api/students', []);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'phone']);
    }

    public function test_duplicate_email_returns_422_validation_error(): void
    {
        $this->actingAs(User::factory()->create());

        Student::create([
            'name' => 'Existing Student',
            'email' => 'existing@example.com',
            'phone' => '9800000001',
        ]);

        $response = $this->postJson('/api/students', [
            'name' => 'Another Student',
            'email' => 'existing@example.com',
            'phone' => '9800000002',
        ]);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);
    }

    public function test_update_keeps_unique_email_and_returns_200(): void
    {
        $this->actingAs(User::factory()->create());

        $student = Student::create([
            'name' => 'Old Name',
            'email' => 'old@example.com',
            'phone' => '9800000003',
        ]);

        $response = $this->putJson("/api/students/{$student->id}", [
            'name' => 'New Name',
            'email' => 'old@example.com',
            'phone' => '9800000004',
            'address' => 'Pokhara',
            'date_of_birth' => '1999-05-20',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('data.name', 'New Name')
            ->assertJsonPath('data.address', 'Pokhara');
        $this->assertDatabaseHas('students', ['id' => $student->id, 'name' => 'New Name']);
    }

    public function test_destroy_returns_204_and_removes_student(): void
    {
        $this->actingAs(User::factory()->create());

        $student = Student::create([
            'name' => 'Delete Me',
            'email' => 'delete@example.com',
            'phone' => '9800000005',
        ]);

        $response = $this->deleteJson("/api/students/{$student->id}");

        $response->assertNoContent();
        $this->assertModelMissing($student);
    }

    public function test_missing_student_returns_404(): void
    {
        $this->actingAs(User::factory()->create());

        $this->getJson('/api/students/999999')->assertNotFound();
    }

    public function test_student_api_requires_authentication(): void
    {
        $this->getJson('/api/students')->assertUnauthorized();
    }
}
