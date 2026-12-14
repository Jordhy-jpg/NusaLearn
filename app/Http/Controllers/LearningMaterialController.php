<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\LearningMaterial;
use App\Models\User;
use App\Services\ProgressionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Displays individual learning material pages and their completion summary screens within a course.
 */
class LearningMaterialController extends Controller
{
    /**
     * Display a learning material's overview, step counts, and unlock/completion status.
     *
     * Aborts with 404 if the course is not published, and renders `materials.show`.
     */
    public function show(Course $course, LearningMaterial $learningMaterial, ProgressionService $progression): View
    {
        abort_unless($course->is_published, 404);

        $learningMaterial->load(['steps']);

        $learner = auth()->user();
        $firstMaterial = $course->learningMaterials()->orderBy('order')->first();
        if ($learner instanceof User && $firstMaterial?->is($learningMaterial)) {
            $progression->ensureEnrolled($learner, $course);
        }

        $completedStepIds = $learner instanceof User
            ? $progression->completedStepIds($learner, $learningMaterial)
            : [];
        $isUnlocked = $learner === null || $progression->isMaterialUnlocked($learner, $learningMaterial);
        $isCompleted = $learner instanceof User && $progression->isMaterialCompleted($learner, $learningMaterial);
        $resumeStep = $learner instanceof User
            ? ($isUnlocked ? $progression->firstIncompleteStep($learner, $learningMaterial) : null)
            : $learningMaterial->steps->sortBy('order')->first();

        return view('materials.show', [
            'course' => $course,
            'material' => $learningMaterial,
            'isUnlocked' => $isUnlocked,
            'isCompleted' => $isCompleted,
            'contentStepsCount' => $learningMaterial->steps->filter->isContent()->count(),
            'quizStepsCount' => $learningMaterial->steps->filter->isMultipleChoice()->count(),
            'completedStepsCount' => count($completedStepIds),
            'totalStepsCount' => $learningMaterial->steps->count(),
            'resumeStep' => $resumeStep,
        ]);
    }

    /**
     * Display the completion summary for a finished learning material.
     *
     * Aborts with 404 if the course is not published. Redirects back to `materials.show` with a status
     * message if the learner has not completed every step; otherwise renders `materials.finish`.
     */
    public function finish(Course $course, LearningMaterial $learningMaterial, ProgressionService $progression): View|RedirectResponse
    {
        abort_unless($course->is_published, 404);

        $learner = $progression->currentLearner();

        if (! $progression->isMaterialCompleted($learner, $learningMaterial)) {
            return redirect()
                ->route('materials.show', [$course, $learningMaterial])
                ->with('status', 'Complete every step in this material to finish it.');
        }

        return view('materials.finish', [
            'course' => $course,
            'material' => $learningMaterial,
            'nextMaterial' => $progression->nextMaterial($learningMaterial),
            'courseSummary' => $progression->courseProgressSummary($learner, $course),
        ]);
    }
}
