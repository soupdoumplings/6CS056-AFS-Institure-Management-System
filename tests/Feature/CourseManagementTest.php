<?php

use App\Models\Course;
use App\Models\User;

describe('course management', function () {
    it('renders the course list for its owner', function () {
        $user = User::factory()->create();
        $course = Course::factory()->for($user)->create(['name' => 'Editorial Direction']);

        $this->actingAs($user)->get(route('courses.index'))
            ->assertSee('Courses')
            ->assertSee($course->name);
    });

    it('returns only matching courses owned by a regular user', function () {
        $user = User::factory()->create();
        $matchingCourse = Course::factory()->for($user)->create(['name' => 'Laravel Foundations']);
        Course::factory()->for($user)->create(['name' => 'Design Systems']);
        $otherUsersCourse = Course::factory()->create(['name' => 'Laravel Architecture']);

        $this->actingAs($user)->getJson(route('courses.search', ['search' => 'laravel']))
            ->assertOk()
            ->assertJsonPath('0.id', $matchingCourse->id)
            ->assertJsonCount(1)
            ->assertJsonMissing(['id' => $otherUsersCourse->id]);
    });

    it('returns all matching courses for an administrator', function () {
        $admin = User::factory()->create(['role' => 'admin']);
        $firstCourse = Course::factory()->create(['name' => 'Laravel Foundations']);
        $secondCourse = Course::factory()->create(['name' => 'Laravel Architecture']);

        $this->actingAs($admin)->getJson(route('courses.search', ['search' => 'laravel']))
            ->assertOk()
            ->assertJsonCount(2)
            ->assertJsonFragment(['id' => $firstCourse->id])
            ->assertJsonFragment(['id' => $secondCourse->id]);
    });

    it('creates an active course with valid details', function () {
        $payload = [
            'name' => 'Creative Coding',
            'description' => 'An introduction to expressive interfaces.',
            'duration' => 12,
            'fee' => 1250.00,
            'difficulty' => 'Medium',
            'is_active' => true,
        ];

        $this->actingAs(User::factory()->create())->post(route('courses.store'), $payload)
            ->assertRedirect();

        $this->assertDatabaseHas('courses', [
            'name' => 'Creative Coding',
            'difficulty' => 'Medium',
            'is_active' => true,
        ]);
    });

    it('rejects an unsupported course difficulty', function () {
        $this->actingAs(User::factory()->create())
            ->from(route('courses.create'))
            ->post(route('courses.store'), [
                'name' => 'Creative Coding',
                'description' => 'An introduction to expressive interfaces.',
                'duration' => 12,
                'fee' => 1250.00,
                'difficulty' => 'Advanced',
                'is_active' => true,
            ])
            ->assertRedirect(route('courses.create'))
            ->assertSessionHasErrors(['difficulty']);

        $this->assertDatabaseCount('courses', 0);
    });
});
