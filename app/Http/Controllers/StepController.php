<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\LearningMaterial;
use App\Models\Step;
use App\Services\ProgressionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StepController extends Controller
{
    public function show(
        Course $course,
        LearningMaterial $learningMaterial,
        Step $step,
        ProgressionService $progression
    ): View|RedirectResponse {
        abort_unless($course->is_published, 404);

        $learner = $progression->currentLearner();

        if (! $progression->isMaterialUnlocked($learner, $learningMaterial)) {
            return redirect()
                ->route('courses.show', $course)
                ->with('status', 'Complete the previous learning material first to unlock this one.');
        }

        if (! $progression->isStepUnlocked($learner, $step)) {
            $firstIncomplete = $progression->firstIncompleteStep($learner, $learningMaterial);

            if ($firstIncomplete) {
                return redirect()
                    ->route('steps.show', [$course, $learningMaterial, $firstIncomplete])
                    ->with('status', 'Complete the previous step first to unlock this step.');
            }

            return redirect()->route('materials.show', [$course, $learningMaterial]);
        }

        $steps = $learningMaterial->steps()->orderBy('order')->get();
        $completedStepIds = $progression->completedStepIds($learner, $learningMaterial);
        $currentIndex = $steps->search(fn (Step $item): bool => $item->id === $step->id);

        return view('steps.show', [
            'course' => $course,
            'material' => $learningMaterial,
            'step' => $step,
            'steps' => $steps,
            'currentIndex' => $currentIndex === false ? 1 : $currentIndex + 1,
            'completedStepIds' => $completedStepIds,
            'isCompleted' => in_array($step->id, $completedStepIds, true),
            'previousStep' => $progression->previousStep($step),
            'nextStep' => $progression->nextStep($step),
        ]);
    }

    public function complete(
        Request $request,
        Course $course,
        LearningMaterial $learningMaterial,
        Step $step,
        ProgressionService $progression
    ): RedirectResponse {
        abort_unless($course->is_published, 404);

        $learner = $progression->currentLearner();

        if (! $progression->isMaterialUnlocked($learner, $learningMaterial)) {
            return redirect()
                ->route('courses.show', $course)
                ->with('status', 'Complete the previous learning material first.');
        }

        if (! $progression->isStepUnlocked($learner, $step)) {
            $firstIncomplete = $progression->firstIncompleteStep($learner, $learningMaterial);

            return redirect()
                ->route('steps.show', [$course, $learningMaterial, $firstIncomplete ?? $step])
                ->with('status', 'Complete the previous step first.');
        }

        $nextStep = $progression->nextStep($step);

        if ($step->isContent()) {
            $progression->completeContentStep($learner, $step);

            return $nextStep
                ? redirect()->route('steps.show', [$course, $learningMaterial, $nextStep])
                : redirect()->route('materials.finish', [$course, $learningMaterial]);
        }

        $maxIndex = max(0, count($step->options ?? []) - 1);
        $validated = $request->validate([
            'selected_option' => ['required', 'integer', 'min:0', "max:{$maxIndex}"],
        ]);

        $selectedOption = (int) $validated['selected_option'];
        $result = $progression->submitMultipleChoiceAnswer($learner, $step, $selectedOption);

        return redirect()
            ->route('steps.show', [$course, $learningMaterial, $step])
            ->with('quiz_result', [
                ...$result,
                'selected_option' => $selectedOption,
            ]);
    }
}
