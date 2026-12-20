<?php

use App\Enums\CourseLevel;
use App\Enums\CourseSubject;
use App\Enums\StepType;
use App\Enums\UserRole;
use App\Models\Course;
use App\Models\LearningMaterial;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function (): void {
    $this->withoutVite();
});

function adminCourse(array $attributes = []): Course
{
    return Course::factory()->create(array_merge([
        'title' => 'Course '.uniqid(),
        'slug' => 'course-'.uniqid(),
        'description' => 'Course description',
        'subject' => CourseSubject::Mathematics,
        'level' => CourseLevel::JuniorHigh,
    ], $attributes));
}

function tinyPng(string $name): UploadedFile
{
    return UploadedFile::fake()->createWithContent($name, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+j0XcAAAAASUVORK5CYII='));
}

it('restricts admin pages to authenticated admins', function (): void {
    $this->get('/admin')->assertRedirect();
    $this->actingAs(User::factory()->create(['role' => UserRole::Learner]))
        ->get('/admin')->assertForbidden();
    $this->actingAs(User::factory()->create(['role' => UserRole::Admin]))
        ->get('/admin')->assertOk();
});

it('creates, updates, and deletes courses and thumbnails', function (): void {
    Storage::fake('public');
    $admin = User::factory()->create(['role' => UserRole::Admin]);
    $this->actingAs($admin);
    $payload = [
        'title' => 'Algebra Basics',
        'description' => 'A course overview.',
        'subject' => CourseSubject::Mathematics->value,
        'level' => CourseLevel::JuniorHigh->value,
        'is_published' => '1',
        'thumbnail' => tinyPng('course.png'),
    ];

    $this->post(route('admin.courses.store'), $payload)->assertRedirect();
    $course = Course::where('title', 'Algebra Basics')->firstOrFail();
    expect($course->is_published)->toBeTrue();
    Storage::disk('public')->assertExists($course->thumbnail_path);

    $oldPath = $course->thumbnail_path;
    $this->put(route('admin.courses.update', $course), [...$payload, 'title' => 'Algebra Foundations', 'thumbnail' => tinyPng('new.png')])->assertRedirect();
    $course->refresh();
    expect($course->slug)->toBe('algebra-foundations');
    Storage::disk('public')->assertMissing($oldPath);

    $path = $course->thumbnail_path;
    $this->delete(route('admin.courses.destroy', $course))->assertRedirect();
    Storage::disk('public')->assertMissing($path);
});

it('validates course thumbnail size and type', function (): void {
    $admin = User::factory()->create(['role' => UserRole::Admin]);
    $this->actingAs($admin)->from(route('admin.courses.create'))->post(route('admin.courses.store'), [
        'title' => 'Test', 'description' => 'Description', 'subject' => 'mathematics', 'level' => 'junior_high',
        'thumbnail' => UploadedFile::fake()->create('large.jpg', 3000, 'image/jpeg'),
    ])->assertSessionHasErrors('thumbnail');
});

it('creates and reorders materials then compacts order on deletion', function (): void {
    $this->actingAs(User::factory()->create(['role' => UserRole::Admin]));
    $course = adminCourse();
    $make = fn (string $title) => $this->post(route('admin.courses.materials.store', $course), [
        'title' => $title, 'description' => 'Description', 'learning_objectives' => ['Understand the topic'],
    ])->assertRedirect();
    $make('First');
    $make('Second');
    $make('Third');
    $materials = $course->learningMaterials()->get();
    $this->post(route('admin.courses.materials.move', [$course, $materials[2], 'up']))->assertRedirect();
    expect($course->learningMaterials()->pluck('title')->all())->toBe(['First', 'Third', 'Second']);
    $this->delete(route('admin.courses.materials.destroy', [$course, $materials[0]]))->assertRedirect();
    expect($course->learningMaterials()->pluck('order')->all())->toBe([1, 2]);
});

it('rejects a material nested under another course', function (): void {
    $this->actingAs(User::factory()->create(['role' => UserRole::Admin]));
    $course = adminCourse();
    $otherCourse = adminCourse();
    $material = $course->learningMaterials()->create(['slug' => 'lesson', 'title' => 'Lesson', 'description' => 'Description', 'learning_objectives' => ['Objective'], 'order' => 1]);

    $this->get(route('admin.courses.materials.edit', [$otherCourse, $material]))->assertNotFound();
});

it('opens step management by material id when courses reuse material slugs', function (): void {
    $this->actingAs(User::factory()->create(['role' => UserRole::Admin]));
    $firstCourse = adminCourse();
    $secondCourse = adminCourse();
    $first = $firstCourse->learningMaterials()->create(['slug' => 'intro', 'title' => 'First intro', 'description' => 'Description', 'learning_objectives' => ['Objective'], 'order' => 1]);
    $second = $secondCourse->learningMaterials()->create(['slug' => 'intro', 'title' => 'Second intro', 'description' => 'Description', 'learning_objectives' => ['Objective'], 'order' => 1]);

    $this->get(route('admin.materials.steps.index', $second))->assertOk()->assertSee('Second intro');
});

it('creates, reorders, and deletes steps with illustration cleanup', function (): void {
    Storage::fake('public');
    $admin = User::factory()->create(['role' => UserRole::Admin]);
    $this->actingAs($admin);
    $material = LearningMaterial::factory()->create(['course_id' => adminCourse()->id, 'slug' => 'lesson-'.uniqid(), 'title' => 'Lesson', 'description' => 'Description', 'learning_objectives' => ['Objective'], 'order' => 1]);
    $content = fn (string $title, ?UploadedFile $image = null) => array_filter([
        'type' => StepType::Content->value, 'title' => $title, 'body' => 'Lesson content', 'image' => $image,
    ]);
    $this->post(route('admin.materials.steps.store', $material), $content('First', tinyPng('step.png')))->assertRedirect();
    $this->post(route('admin.materials.steps.store', $material), $content('Second'))->assertRedirect();
    $steps = $material->steps()->get();
    $savedImage = $steps[0]->image_path;
    Storage::disk('public')->assertExists($savedImage);
    $this->post(route('admin.materials.steps.move', [$material, $steps[1], 'up']))->assertRedirect();
    expect($material->steps()->pluck('title')->all())->toBe(['Second', 'First']);
    $this->delete(route('admin.materials.steps.destroy', [$material, $steps[0]]))->assertRedirect();
    Storage::disk('public')->assertMissing($savedImage);
    expect($material->steps()->pluck('order')->all())->toBe([1]);
});

it('validates YouTube URLs and multiple choice answer indexes', function (): void {
    $this->actingAs(User::factory()->create(['role' => UserRole::Admin]));
    $material = LearningMaterial::factory()->create(['course_id' => adminCourse()->id, 'slug' => 'lesson-'.uniqid(), 'title' => 'Lesson', 'description' => 'Description', 'learning_objectives' => ['Objective'], 'order' => 1]);
    $this->from(route('admin.materials.steps.create', $material))->post(route('admin.materials.steps.store', $material), [
        'type' => StepType::Content->value, 'title' => 'Video', 'video_url' => 'https://example.com/video',
    ])->assertSessionHasErrors('video_url');
    $this->from(route('admin.materials.steps.create', $material))->post(route('admin.materials.steps.store', $material), [
        'type' => StepType::MultipleChoice->value, 'title' => 'Question', 'question_prompt' => 'Pick one',
        'options' => ['A', 'B'], 'correct_option_index' => 2,
    ])->assertSessionHasErrors('correct_option_index');
});

it('compacts sparse quiz options and remaps the correct option', function (): void {
    $this->actingAs(User::factory()->create(['role' => UserRole::Admin]));
    $material = LearningMaterial::factory()->create([
        'course_id' => adminCourse()->id,
        'slug' => 'quiz-'.uniqid(),
        'title' => 'Quiz',
        'description' => 'Description',
        'learning_objectives' => ['Objective'],
        'order' => 1,
    ]);

    $this->post(route('admin.materials.steps.store', $material), [
        'type' => StepType::MultipleChoice->value,
        'title' => 'Question',
        'question_prompt' => 'Choose the answer',
        'options' => ['Alpha', '', 'Gamma', ''],
        'correct_option_index' => 2,
    ])->assertRedirect();

    $step = $material->steps()->firstOrFail();
    expect($step->options)->toBe(['Alpha', 'Gamma'])
        ->and($step->correct_option_index)->toBe(1);

    $this->from(route('admin.materials.steps.create', $material))->post(route('admin.materials.steps.store', $material), [
        'type' => StepType::MultipleChoice->value,
        'title' => 'Invalid question',
        'question_prompt' => 'Choose the answer',
        'options' => ['Alpha', '', 'Gamma', ''],
        'correct_option_index' => 1,
    ])->assertSessionHasErrors('correct_option_index');
});

it('shows the admin navbar link only to admins and links admin dashboard to courses', function (): void {
    $admin = User::factory()->create(['name' => 'Demo Admin', 'role' => UserRole::Admin]);
    $learner = User::factory()->create(['name' => 'Demo Learner', 'role' => UserRole::Learner]);

    $this->actingAs($admin)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSeeInOrder([route('admin.dashboard'), 'Admin', 'Demo Admin'], false);

    $this->actingAs($learner)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertDontSee(route('admin.dashboard'), false);

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee(route('admin.courses.index'), false)
        ->assertSee('Manage courses');
});

it('disables hidden multiple choice inputs when creating a content step', function (): void {
    $this->actingAs(User::factory()->create(['role' => UserRole::Admin]));
    $material = LearningMaterial::factory()->create([
        'course_id' => adminCourse()->id,
        'slug' => 'content-step-'.uniqid(),
        'title' => 'Content Lesson',
        'description' => 'Description',
        'learning_objectives' => ['Objective'],
        'order' => 1,
    ]);

    $response = $this->get(route('admin.materials.steps.create', $material))->assertOk();
    $html = $response->getContent();

    expect($html)->toContain('data-multiple-choice  hidden')
        ->and($html)->toMatch('/name="options\[\]"[^>]*required[^>]*disabled/');
});
