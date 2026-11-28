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

class CourseController extends Controller
{
    public function index(Request $request, ProgressionService $progression): View
    {
        $learner = $progression->currentLearner();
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
                'summary' => $progression->courseProgressSummary($learner, $course),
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

    public function show(Course $course, ProgressionService $progression): View
    {
        abort_unless($course->is_published, 404);

        $learner = $progression->currentLearner();
        $course->load(['learningMaterials.steps']);

        $summary = $progression->courseProgressSummary($learner, $course);
        $completedMaterialIds = $progression->completedMaterialIds($learner, $course);

        $materials = $course->learningMaterials->map(function (LearningMaterial $material) use ($progression, $learner, $completedMaterialIds): array {
            $completedStepIds = $progression->completedStepIds($learner, $material);
            $isCompleted = in_array($material->id, $completedMaterialIds, true);
            $isUnlocked = $progression->isMaterialUnlocked($learner, $material);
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
