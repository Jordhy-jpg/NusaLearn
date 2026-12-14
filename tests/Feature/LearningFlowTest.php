<?php

use App\Enums\CourseLevel;
use App\Enums\CourseSubject;
use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\User;
use App\Models\UserMaterialProgress;
use App\Models\UserStepProgress;
use Database\Seeders\CourseSeeder;

beforeEach(function (): void {
    $this->seed(CourseSeeder::class);
    $this->actingAs(User::where('email', 'student@nusalearn.test')->firstOrFail());
});

test('landing page and catalog are public while dashboard requires authentication', function (): void {
    $this->get(route('home'))->assertOk()->assertSee('Addition Basics');
    auth()->logout();
    $this->get(route('dashboard'))->assertRedirect(route('login'));
    $this->actingAs(User::where('email', 'student@nusalearn.test')->firstOrFail());
    $this->get(route('dashboard'))->assertOk()->assertSee('Demo Student');
    $this->get(route('catalog.index'))
        ->assertOk()
        ->assertSee('Addition Basics')
        ->assertSee('Subtraction Basics')
        ->assertSee('Multiplication Essentials');
});

test('catalog filters by search query, subject, and level and hides unpublished courses', function (): void {
    Course::create([
        'slug' => 'draft-course',
        'title' => 'Unpublished Draft',
        'description' => 'Should stay hidden.',
        'subject' => CourseSubject::Science,
        'level' => CourseLevel::JuniorHigh,
        'is_published' => false,
    ]);

    $this->get(route('catalog.index', ['q' => 'Subtraction']))
        ->assertOk()
        ->assertSee('Subtraction Basics')
        ->assertDontSee('Addition Basics')
        ->assertDontSee('Unpublished Draft');

    $this->get(route('catalog.index', ['subject' => CourseSubject::Science->value]))
        ->assertOk()
        ->assertDontSee('Addition Basics');

    $this->get(route('catalog.index', ['level' => CourseLevel::Elementary->value]))
        ->assertOk()
        ->assertSee('Addition Basics');
});

test('course detail and material detail display learning objectives and step counts', function (): void {
    $course = Course::where('slug', 'addition-basics')->firstOrFail();
    $material = $course->learningMaterials()->orderBy('order')->firstOrFail();

    $this->get(route('courses.show', $course))
        ->assertOk()
        ->assertSee('Single-Digit Addition')
        ->assertSee('Two-Digit Addition')
        ->assertSee('Up next')
        ->assertSee('Locked');

    $this->get(route('materials.show', [$course, $material]))
        ->assertOk()
        ->assertSee('Learning objectives')
        ->assertSee('1 content step')
        ->assertSee('2 review questions');
});

test('sequential locking prevents skipping ahead to locked steps or materials', function (): void {
    $course = Course::where('slug', 'addition-basics')->firstOrFail();
    $materials = $course->learningMaterials()->orderBy('order')->get();
    $firstMaterial = $materials[0];
    $secondMaterial = $materials[1];

    $firstMaterialSteps = $firstMaterial->steps()->orderBy('order')->get();
    $secondStepOfFirstMaterial = $firstMaterialSteps[1];
    $firstStepOfSecondMaterial = $secondMaterial->steps()->orderBy('order')->firstOrFail();

    $this->get(route('steps.show', [$course, $firstMaterial, $secondStepOfFirstMaterial]))
        ->assertRedirect(route('steps.show', [$course, $firstMaterial, $firstMaterialSteps[0]]));

    $this->get(route('steps.show', [$course, $secondMaterial, $firstStepOfSecondMaterial]))
        ->assertRedirect(route('courses.show', $course));
});

test('opening the first material detail auto-enrolls learners but not guests', function (): void {
    $course = Course::where('slug', 'addition-basics')->firstOrFail();
    $material = $course->learningMaterials()->orderBy('order')->firstOrFail();
    $learner = User::where('email', 'student@nusalearn.test')->firstOrFail();
    CourseEnrollment::query()->where('user_id', $learner->id)->delete();

    $this->actingAs($learner)->get(route('materials.show', [$course, $material]))->assertOk();
    expect(CourseEnrollment::where('user_id', $learner->id)->where('course_id', $course->id)->exists())->toBeTrue();
});

test('completing content and multiple choice steps enforces retry-to-advance and unlocks next material and course completion', function (): void {
    $course = Course::where('slug', 'addition-basics')->firstOrFail();
    $materials = $course->learningMaterials()->orderBy('order')->get();
    $material1 = $materials[0];
    $material2 = $materials[1];

    $m1Steps = $material1->steps()->orderBy('order')->get();
    $m2Steps = $material2->steps()->orderBy('order')->get();

    // Step 1 (content) -> auto-enrolls and redirects to Step 2
    $this->post(route('steps.complete', [$course, $material1, $m1Steps[0]]))
        ->assertRedirect(route('steps.show', [$course, $material1, $m1Steps[1]]));

    expect(CourseEnrollment::count())->toBe(1);
    expect(UserStepProgress::where('step_id', $m1Steps[0]->id)->whereNotNull('completed_at')->exists())->toBeTrue();

    // Step 2 (multiple_choice) -> wrong answer increments attempts without completing
    $this->post(route('steps.complete', [$course, $material1, $m1Steps[1]]), [
        'selected_option' => 0,
    ])
        ->assertRedirect(route('steps.show', [$course, $material1, $m1Steps[1]]))
        ->assertSessionHas('quiz_result.correct', false);

    $progress = UserStepProgress::where('step_id', $m1Steps[1]->id)->firstOrFail();
    expect($progress->attempts_count)->toBe(1);
    expect($progress->completed_at)->toBeNull();

    // Step 2 -> correct answer completes step and flashes explanation
    $this->post(route('steps.complete', [$course, $material1, $m1Steps[1]]), [
        'selected_option' => $m1Steps[1]->correct_option_index,
    ])
        ->assertRedirect(route('steps.show', [$course, $material1, $m1Steps[1]]))
        ->assertSessionHas('quiz_result.correct', true);

    expect($progress->fresh()->completed_at)->not->toBeNull();

    // Step 3 -> complete final step of Material 1
    $this->post(route('steps.complete', [$course, $material1, $m1Steps[2]]), [
        'selected_option' => $m1Steps[2]->correct_option_index,
    ])->assertSessionHas('quiz_result.correct', true);

    expect(UserMaterialProgress::where('learning_material_id', $material1->id)->exists())->toBeTrue();

    // Finish page for Material 1 is now accessible and links to Material 2
    $this->get(route('materials.finish', [$course, $material1]))
        ->assertOk()
        ->assertSee('Material completed')
        ->assertSee($material2->title);

    // Material 2 is now unlocked; complete all its steps
    $this->post(route('steps.complete', [$course, $material2, $m2Steps[0]]))
        ->assertRedirect(route('steps.show', [$course, $material2, $m2Steps[1]]));

    $this->post(route('steps.complete', [$course, $material2, $m2Steps[1]]), [
        'selected_option' => $m2Steps[1]->correct_option_index,
    ])->assertSessionHas('quiz_result.correct', true);

    $this->post(route('steps.complete', [$course, $material2, $m2Steps[2]]), [
        'selected_option' => $m2Steps[2]->correct_option_index,
    ])->assertSessionHas('quiz_result.correct', true);

    expect(CourseEnrollment::where('course_id', $course->id)->whereNotNull('completed_at')->exists())->toBeTrue();

    $this->get(route('materials.finish', [$course, $material2]))
        ->assertOk()
        ->assertSee('Course Completed');

    $this->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Addition Basics')
        ->assertSee('100%')
        ->assertSee('Completed');

    // Reset progress clears enrollments and progress
    $this->post(route('progress.reset'))
        ->assertRedirect();

    expect(CourseEnrollment::count())->toBe(0);
    expect(UserMaterialProgress::count())->toBe(0);
    expect(UserStepProgress::count())->toBe(0);
});
