<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\LearningMaterial;
use App\Services\ProgressionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LearningMaterialController extends Controller
{
    public function show(Course $course, LearningMaterial $learningMaterial, ProgressionService $progression): View
    {
        abort_unless($course->is_published, 404);

        $learner = $progression->currentLearner();
        $learningMaterial->load(['steps']);

        $completedStepIds = $progression->completedStepIds($learner, $learningMaterial);
        $isUnlocked = $progression->isMaterialUnlocked($learner, $learningMaterial);
        $isCompleted = $progression->isMaterialCompleted($learner, $learningMaterial);

        return view('materials.show', [
            'course' => $course,
            'material' => $learningMaterial,
            'isUnlocked' => $isUnlocked,
            'isCompleted' => $isCompleted,
            'contentStepsCount' => $learningMaterial->steps->filter->isContent()->count(),
            'quizStepsCount' => $learningMaterial->steps->filter->isMultipleChoice()->count(),
            'completedStepsCount' => count($completedStepIds),
            'totalStepsCount' => $learningMaterial->steps->count(),
            'resumeStep' => $isUnlocked ? $progression->firstIncompleteStep($learner, $learningMaterial) : null,
        ]);
    }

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
