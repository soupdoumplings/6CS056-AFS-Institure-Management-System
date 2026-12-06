<?php

use App\Models\Course;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

describe('authentication', function () {
    it('registers a user with the default role and ignores an attempted admin role', function () {
        $response = $this->post(route('register.store'), [
            'name' => 'Asha Rai',
            'email' => 'asha@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
        ]);

        $response->assertRedirect(route('courses.index'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'asha@example.test', 'role' => 'user']);
    });

    it('rejects invalid registration details', function () {
        User::factory()->create(['email' => 'taken@example.test']);

        $this->from(route('register'))
            ->post(route('register.store'), [
                'name' => '',
                'email' => 'taken@example.test',
                'password' => 'password123',
                'password_confirmation' => 'different-password',
            ])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors(['name', 'email', 'password']);
    });

    it('logs in a user with valid credentials', function () {
        $user = User::factory()->create(['password' => 'password123']);

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password123'])
            ->assertRedirect(route('courses.index'));

        $this->assertAuthenticatedAs($user);
    });

    it('rejects invalid login credentials', function () {
        $user = User::factory()->create(['password' => 'password123']);

        $this->from(route('login'))
            ->post(route('login.store'), ['email' => $user->email, 'password' => 'wrong-password'])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    });

    it('redirects guests away from protected resources', function () {
        $this->get(route('courses.index'))->assertRedirect(route('login'));
        $this->get(route('students.index'))->assertRedirect(route('login'));
    });

    it('logs out an authenticated user', function () {
        $this->actingAs(User::factory()->create())
            ->post(route('logout'))
            ->assertRedirect(route('home'));

        $this->assertGuest();
    });
});

describe('course authorization', function () {
    it('only displays courses owned by a regular user', function () {
        $owner = User::factory()->create();
        $ownedCourse = Course::factory()->for($owner)->create(['name' => 'Owned Course']);
        $otherCourse = Course::factory()->create(['name' => 'Other Course']);

        $this->actingAs($owner)->get(route('courses.index'))
            ->assertSee($ownedCourse->name)
            ->assertDontSee($otherCourse->name);
    });

    it('assigns the authenticated user as the course owner', function () {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('courses.store'), [
            'name' => 'Secure Course',
            'description' => 'A course with a trusted owner.',
            'duration' => 6,
            'fee' => 500,
            'difficulty' => 'Easy',
            'is_active' => true,
            'user_id' => User::factory()->create()->id,
        ])->assertRedirect(route('courses.index'));

        $this->assertDatabaseHas('courses', ['name' => 'Secure Course', 'user_id' => $user->id]);
    });

    it('forbids a regular user from managing another users course', function () {
        $course = Course::factory()->create();
        $otherUser = User::factory()->create();

        expect(Gate::forUser($otherUser)->allows('manage-course', $course))->toBeFalse();

        $this->actingAs($otherUser)->get(route('courses.show', $course))->assertForbidden();
    });

    it('allows an administrator to manage every course', function () {
        $admin = User::factory()->create(['role' => 'admin']);
        $course = Course::factory()->create();

        expect(Gate::forUser($admin)->allows('manage-course', $course))->toBeTrue();

        $this->actingAs($admin)->get(route('courses.show', $course))->assertOk();
    });
});
