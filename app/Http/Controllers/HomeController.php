<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Services\ProgressionService;
use Illuminate\View\View;

class HomeController extends Controller
{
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
