<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\LearningMaterial;
use App\Models\Step;
use App\Services\ProgressionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Handles viewing and completing individual content and multiple-choice steps within a learning material.
 */
class StepController extends Controller
{
    /**
     * Display a single learning step if its material and preceding steps are unlocked.
     *
     * Aborts with 404 if the course is not published. Redirects to `courses.show` when the material is locked,
     * or to the first incomplete step (falling back to `materials.show`) when the step is locked;
     * otherwise renders `steps.show`.
     */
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

        $progression->ensureEnrolled($learner, $course);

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

    /**
     * Complete a content step or grade a multiple-choice quiz submission.
     *
     * Aborts with 404 if the course is not published, and redirects if the material or step is locked.
     * Content steps redirect to the next step (`steps.show`) or `materials.finish`; multiple-choice
     * steps validate `selected_option` and redirect back to `steps.show` with `quiz_result` flash data.
     */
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

        // Content steps are marked complete immediately and advance to the next step or material finish screen.
        if ($step->isContent()) {
            $progression->completeContentStep($learner, $step);

            return $nextStep
                ? redirect()->route('steps.show', [$course, $learningMaterial, $nextStep])
                : redirect()->route('materials.finish', [$course, $learningMaterial]);
        }

        // Constrain selected_option to the 0-based indices of the step's options.
        $maxIndex = max(0, count($step->options ?? []) - 1);
        $validated = $request->validate([
            'selected_option' => ['required', 'integer', 'min:0', "max:{$maxIndex}"],
        ]);

        $selectedOption = (int) $validated['selected_option'];
        $result = $progression->submitMultipleChoiceAnswer($learner, $step, $selectedOption);

        // Flash grading outcome, attempt count, explanation, and chosen option back to the step view.
        return redirect()
            ->route('steps.show', [$course, $learningMaterial, $step])
            ->with('quiz_result', [
                ...$result,
                'selected_option' => $selectedOption,
            ]);
    }
}
