<?php

use App\Models\Student;
use App\Models\User;

describe('student management', function () {
    it('renders the student register data shell', function () {
        $this->actingAs(User::factory()->create())->get(route('students.index'))
            ->assertSee('Students')
            ->assertSee('id="student-results"', false);
    });

    it('returns matching students with pagination data', function () {
        $matchingStudent = Student::factory()->create(['name' => 'Maya Sherpa']);
        Student::factory()->count(10)->create(['name' => 'Other Student']);

        $this->actingAs(User::factory()->create())
            ->getJson(route('students.data', ['search' => 'maya', 'page' => 1]))
            ->assertOk()
            ->assertJsonPath('students.0.id', $matchingStudent->id)
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 1)
            ->assertJsonCount(1, 'students');
    });

    it('returns the requested student page', function () {
        Student::factory()->count(10)->create(['created_at' => now()->subMinute()]);
        $newestStudent = Student::factory()->create(['created_at' => now()]);

        $this->actingAs(User::factory()->create())
            ->getJson(route('students.data', ['page' => 2]))
            ->assertOk()
            ->assertJsonPath('current_page', 2)
            ->assertJsonPath('last_page', 2)
            ->assertJsonCount(1, 'students')
            ->assertJsonMissing(['id' => $newestStudent->id]);
    });

    it('creates a student with valid details', function () {
        $payload = [
            'name' => 'Maya Sherpa',
            'email' => 'maya@example.test',
            'phone' => '+977 9800000000',
            'address' => 'Kathmandu',
            'date_of_birth' => '2002-03-14',
        ];

        $this->actingAs(User::factory()->create())->post(route('students.store'), $payload)
            ->assertRedirect();

        $this->assertDatabaseHas('students', ['name' => 'Maya Sherpa', 'email' => 'maya@example.test']);
    });

    it('rejects a student without required details', function () {
        $this->actingAs(User::factory()->create())
            ->from(route('students.create'))
            ->post(route('students.store'), [])
            ->assertRedirect(route('students.create'))
            ->assertSessionHasErrors(['name', 'email', 'phone']);

        $this->assertDatabaseCount('students', 0);
    });
});
