<?php

use App\Livewire\QuizSubmission;
use App\Models\Course;
use App\Models\User;
use Database\Seeders\CourseSeeder;
use Livewire\Livewire;

beforeEach(function (): void {
    $this->seed(CourseSeeder::class);
});

test('learner can retry a wrong quiz answer and complete the step with a correct answer', function (): void {
    $learner = User::where('email', 'student@nusalearn.test')->firstOrFail();
    $this->actingAs($learner);

    $course = Course::where('slug', 'addition-basics')->firstOrFail();
    $material = $course->learningMaterials()->where('order', 1)->firstOrFail();
    $steps = $material->steps()->orderBy('order')->get();
    $quiz = $steps[1];

    $this->post(route('steps.complete', [$course, $material, $steps[0]]));

    Livewire::test(QuizSubmission::class, [
        'course' => $course,
        'material' => $material,
        'step' => $quiz,
        'previousStep' => $steps[0],
        'nextStep' => $steps[2],
        'isCompleted' => false,
    ])
        ->set('selectedOption', 0)
        ->call('submit')
        ->assertSet('result.correct', false)
        ->assertSee('Not quite')
        ->set('selectedOption', $quiz->correct_option_index)
        ->call('submit')
        ->assertSet('result.correct', true)
        ->assertSee('Correct!')
        ->assertSee('Continue')
        ->assertSee($quiz->explanation);
});
