<?php

namespace App\Http\Controllers;

use App\Enums\CourseLevel;
use App\Enums\CourseSubject;
use App\Models\Course;
use App\Models\LearningMaterial;
use App\Models\Step;
use App\Services\ProgressionService;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Handles the public course catalog and individual course overview pages for the current learner.
 */
class CourseController extends Controller
{
    /**
     * Display the published course catalog with optional search, subject, and level filters.
     *
     * Renders the `catalog.index` view with each course paired with the current learner's progress summary.
     */
    public function index(Request $request, ProgressionService $progression): View
    {
        $learner = auth()->user();
        $search = trim($request->string('q')->toString());
        $subject = CourseSubject::tryFrom($request->string('subject')->toString());
        $level = CourseLevel::tryFrom($request->string('level')->toString());

        $coursesQuery = Course::published()
            ->withCount(['learningMaterials', 'steps'])
            ->orderBy('id');

        if ($search !== '') {
            $coursesQuery->where(function ($query) use ($search): void {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($subject !== null) {
            $coursesQuery->where('subject', $subject);
        }

        if ($level !== null) {
            $coursesQuery->where('level', $level);
        }

        $courses = $coursesQuery->get()->map(function (Course $course) use ($progression, $learner): array {
            return [
                'course' => $course,
                'summary' => $progression->courseProgressSummaryFor($learner, $course),
            ];
        });

        return view('catalog.index', [
            'courses' => $courses,
            'search' => $search,
            'selectedSubject' => $subject?->value,
            'selectedLevel' => $level?->value,
            'subjects' => CourseSubject::cases(),
            'levels' => CourseLevel::cases(),
        ]);
    }

    /**
     * Display a published course overview and its ordered learning materials.
     *
     * Aborts with 404 if the course is not published, and renders `courses.show` with unlock,
     * completion, and resume-step metadata for each material.
     */
    public function show(Course $course, ProgressionService $progression): View
    {
        abort_unless($course->is_published, 404);

        $learner = auth()->user();
        $course->load(['learningMaterials.steps']);

        $summary = $progression->courseProgressSummaryFor($learner, $course);
        $completedMaterialIds = $learner ? $progression->completedMaterialIds($learner, $course) : [];

        $materials = $course->learningMaterials->map(function (LearningMaterial $material) use ($progression, $learner, $completedMaterialIds): array {
            $completedStepIds = $learner ? $progression->completedStepIds($learner, $material) : [];
            $isCompleted = in_array($material->id, $completedMaterialIds, true);
            $isUnlocked = $learner
                ? $progression->isMaterialUnlocked($learner, $material)
                : $material->order === 1;
            // Pick the first incomplete step to resume from, or fall back to the first step if all are complete.
            $resumeStep = $isUnlocked
                ? ($material->steps->first(fn (Step $step): bool => ! in_array($step->id, $completedStepIds, true)) ?? $material->steps->first())
                : null;

            return [
                'material' => $material,
                'is_unlocked' => $isUnlocked,
                'is_completed' => $isCompleted,
                'completed_steps' => count($completedStepIds),
                'total_steps' => $material->steps->count(),
                'resume_step' => $resumeStep,
            ];
        });

        return view('courses.show', [
            'course' => $course,
            'summary' => $summary,
            'materials' => $materials,
        ]);
    }
}
