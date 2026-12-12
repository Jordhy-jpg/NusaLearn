<?php

use App\Enums\CourseLevel;
use App\Enums\CourseSubject;
use App\Enums\StepType;
use App\Enums\UserRole;
use App\Models\Course;
use App\Models\LearningMaterial;
use App\Models\Step;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('a visitor can register a learner account and is signed in', function (): void {
    $response = $this->post(route('register.store'), [
        'name' => 'Ayu Putri',
        'email' => 'ayu@example.test',
        'password' => 'secure-password',
        'password_confirmation' => 'secure-password',
        'role' => 'admin',
    ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticated();
    expect(auth()->user()->role)->toBe(UserRole::Learner);
    $this->assertDatabaseHas('users', [
        'email' => 'ayu@example.test',
        'role' => UserRole::Learner->value,
    ]);
});

test('login honors intended destination and logout returns to the landing page', function (): void {
    $user = User::factory()->create(['email' => 'learner@example.test', 'password' => 'correct-password']);

    $this->get(route('dashboard'))->assertRedirect(route('login'));
    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'correct-password',
        'remember' => true,
    ])->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);
    $this->post(route('logout'))->assertRedirect(route('home'));
    $this->assertGuest();
});

test('profile updates name email and password only after confirming the current password', function (): void {
    $user = User::factory()->create(['password' => 'old-password']);
    $this->actingAs($user);

    $this->patch(route('profile.update'), [
        'name' => 'New Name',
        'email' => 'new@example.test',
        'current_password' => 'old-password',
        'password' => 'new-password',
        'password_confirmation' => 'new-password',
    ])->assertRedirect();

    $user->refresh();
    expect($user->name)->toBe('New Name')
        ->and($user->email)->toBe('new@example.test')
        ->and(Hash::check('new-password', $user->password))->toBeTrue();

    $this->patch(route('profile.update'), [
        'name' => 'Changed Name',
        'email' => 'new@example.test',
        'current_password' => 'incorrect',
        'password' => 'another-password',
        'password_confirmation' => 'another-password',
    ])->assertSessionHasErrors('current_password');
});

test('profile and admin routes require authentication and admin privileges', function (): void {
    $this->get(route('profile.edit'))->assertRedirect(route('login'));
    $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

    $this->actingAs(User::factory()->create());
    $this->get(route('profile.edit'))->assertOk();
    $this->get(route('admin.dashboard'))->assertForbidden();
});

test('public course pages do not create anonymous demo accounts', function (): void {
    $course = Course::create([
        'slug' => 'guest-preview',
        'title' => 'Guest Preview',
        'description' => 'A public course preview.',
        'subject' => CourseSubject::Mathematics,
        'level' => CourseLevel::Elementary,
        'is_published' => true,
    ]);
    $material = LearningMaterial::create([
        'course_id' => $course->id,
        'slug' => 'first-topic',
        'title' => 'First Topic',
        'description' => 'Preview this topic.',
        'learning_objectives' => ['Explore the topic.'],
        'order' => 1,
    ]);
    Step::create([
        'learning_material_id' => $material->id,
        'type' => StepType::Content,
        'title' => 'Introduction',
        'order' => 1,
        'body' => 'Start here.',
    ]);

    $this->get(route('home'))->assertOk();
    $this->get(route('catalog.index'))->assertOk();
    $this->get(route('materials.show', [$course, $material]))->assertOk()->assertSee('Log in to start material');

    expect(User::count())->toBe(0);
});
