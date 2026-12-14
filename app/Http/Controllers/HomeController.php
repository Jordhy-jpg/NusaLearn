<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Services\ProgressionService;
use Illuminate\View\View;

/**
 * Handles the application landing page with featured published courses and a continue-learning shortcut.
 */
class HomeController extends Controller
{
    /**
     * Display the home page with published courses and the learner's next step target.
     *
     * Renders the `home` view.
     */
    public function index(ProgressionService $progression): View
    {
        $learner = auth()->user();

        $featuredCourses = Course::published()
            ->withCount(['learningMaterials', 'steps'])
            ->orderBy('id')
            ->get()
            ->map(function (Course $course) use ($progression, $learner): array {
                return [
                    'course' => $course,
                    'summary' => $progression->courseProgressSummaryFor($learner, $course),
                ];
            });

        return view('home', [
            'featuredCourses' => $featuredCourses,
            'continueTarget' => $learner ? $progression->continueLearningTarget($learner) : null,
        ]);
    }
}
