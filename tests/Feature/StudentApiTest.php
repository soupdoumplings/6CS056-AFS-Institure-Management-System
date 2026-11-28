<?php

use App\Models\Student;

describe('student API', function () {
    it('lists students as API resources', function () {
        $student = Student::factory()->create();

        $this->getJson('/api/students')
            ->assertOk()
            ->assertJsonPath('data.0.id', $student->id)
            ->assertJsonStructure(['data' => [['id', 'name', 'email', 'phone', 'address', 'date_of_birth', 'age']]]);
    });

    it('creates, updates, and deletes a student', function () {
        $payload = Student::factory()->raw([
            'date_of_birth' => '2002-03-14',
            'email' => 'maya@example.test',
        ]);

        $this->postJson('/api/students', $payload)
            ->assertCreated()
            ->assertJsonPath('data.email', $payload['email']);

        $student = Student::where('email', $payload['email'])->firstOrFail();
        $payload['email'] = 'updated@example.test';

        $this->putJson("/api/students/{$student->id}", $payload)
            ->assertOk()
            ->assertJsonPath('data.email', $payload['email']);

        $this->deleteJson("/api/students/{$student->id}")
            ->assertNoContent();

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    });

    it('validates student creation requests', function () {
        $this->postJson('/api/students', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'phone']);
    });
});
