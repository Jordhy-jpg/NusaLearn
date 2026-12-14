<?php

namespace App\Livewire;

use App\Models\Course;
use App\Models\LearningMaterial;
use App\Models\Step;
use App\Services\ProgressionService;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;

class QuizSubmission extends Component
{
    #[Locked]
    public int $courseId;

    #[Locked]
    public int $materialId;

    #[Locked]
    public int $stepId;

    public ?int $selectedOption = null;

    #[Locked]
    public ?array $result = null;

    #[Locked]
    public ?int $previousStepId = null;

    #[Locked]
    public ?int $nextStepId = null;

    #[Locked]
    public bool $isCompleted = false;

    public function mount(Course $course, LearningMaterial $material, Step $step, ?Step $previousStep = null, ?Step $nextStep = null, bool $isCompleted = false): void
    {
        $this->courseId = $course->id;
        $this->materialId = $material->id;
        $this->stepId = $step->id;
        $this->previousStepId = $previousStep?->id;
        $this->nextStepId = $nextStep?->id;
        $this->isCompleted = $isCompleted;
        $this->result = session('quiz_result');
    }

    public function submit(ProgressionService $progression): void
    {
        $course = Course::query()->findOrFail($this->courseId);
        $material = LearningMaterial::query()->findOrFail($this->materialId);
        $step = Step::query()->findOrFail($this->stepId);

        abort_unless($course->is_published && $material->course_id === $course->id, 404);
        abort_unless($step->learning_material_id === $material->id && $step->isMultipleChoice(), 404);

        $learner = auth()->user();
        abort_unless($learner !== null, 403);
        abort_unless($progression->isMaterialUnlocked($learner, $material), 403);
        abort_unless($progression->isStepUnlocked($learner, $step), 403);

        $validated = $this->validate([
            'selectedOption' => ['required', 'integer', Rule::in(array_keys($step->options ?? []))],
        ]);

        $this->result = [
            ...$progression->submitMultipleChoiceAnswer($learner, $step, (int) $validated['selectedOption']),
            'selected_option' => (int) $validated['selectedOption'],
        ];

        if ($this->result['correct']) {
            $this->isCompleted = true;
        }
    }

    public function render()
    {
        return view('livewire.quiz-submission', [
            'course' => Course::query()->findOrFail($this->courseId),
            'material' => LearningMaterial::query()->findOrFail($this->materialId),
            'step' => Step::query()->findOrFail($this->stepId),
            'previousStep' => $this->previousStepId ? Step::query()->findOrFail($this->previousStepId) : null,
            'nextStep' => $this->nextStepId ? Step::query()->findOrFail($this->nextStepId) : null,
            'isCompleted' => $this->isCompleted,
        ]);
    }
}
