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
        $learner = $progression->currentLearner();

        $featuredCourses = Course::published()
            ->withCount(['learningMaterials', 'steps'])
            ->orderBy('id')
            ->get()
            ->map(function (Course $course) use ($progression, $learner): array {
                return [
                    'course' => $course,
                    'summary' => $progression->courseProgressSummary($learner, $course),
                ];
            });

        return view('home', [
            'featuredCourses' => $featuredCourses,
            'continueTarget' => $progression->continueLearningTarget($learner),
        ]);
    }
}
