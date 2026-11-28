<?php

use App\Models\Course;

describe('course API', function () {
    it('lists courses as API resources', function () {
        $course = Course::factory()->create();

        $this->getJson('/api/courses')
            ->assertOk()
            ->assertJsonPath('data.0.id', $course->id)
            ->assertJsonStructure(['data' => [['id', 'name', 'description', 'duration', 'fee', 'difficulty', 'is_active']]]);
    });

    it('creates, updates, and deletes a course', function () {
        $payload = Course::factory()->raw(['name' => 'Creative Coding']);

        $this->postJson('/api/courses', $payload)
            ->assertCreated()
            ->assertJsonPath('data.name', 'Creative Coding');

        $course = Course::where('name', 'Creative Coding')->firstOrFail();
        $payload['name'] = 'Updated Course';

        $this->putJson("/api/courses/{$course->id}", $payload)
            ->assertOk()
            ->assertJsonPath('data.name', 'Updated Course');

        $this->deleteJson("/api/courses/{$course->id}")
            ->assertNoContent();

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    });

    it('validates course creation requests', function () {
        $this->postJson('/api/courses', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'description', 'duration', 'fee', 'difficulty', 'is_active']);
    });
});
