<?php

namespace App\Http\Controllers;

use App\Models\CourseEnrollment;
use App\Models\UserMaterialProgress;
use App\Services\ProgressionService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(ProgressionService $progression): View
    {
        $learner = $progression->currentLearner();

        $enrollments = CourseEnrollment::query()
            ->with('course')
            ->where('user_id', $learner->id)
            ->orderByDesc('updated_at')
            ->get()
            ->filter(fn (CourseEnrollment $enrollment): bool => (bool) $enrollment->course?->is_published);

        $enrolledCourses = $enrollments->map(function (CourseEnrollment $enrollment) use ($progression, $learner): array {
            return [
                'course' => $enrollment->course,
                'enrollment' => $enrollment,
                'summary' => $progression->courseProgressSummary($learner, $enrollment->course),
            ];
        });

        $completedMaterialsCount = UserMaterialProgress::query()
            ->where('user_id', $learner->id)
            ->count();

        $completedCoursesCount = $enrollments
            ->whereNotNull('completed_at')
            ->count();

        return view('dashboard', [
            'learner' => $learner,
            'continueTarget' => $progression->continueLearningTarget($learner),
            'enrolledCourses' => $enrolledCourses,
            'stats' => [
                'enrolled_courses' => $enrolledCourses->count(),
                'completed_materials' => $completedMaterialsCount,
                'completed_courses' => $completedCoursesCount,
            ],
        ]);
    }
}
