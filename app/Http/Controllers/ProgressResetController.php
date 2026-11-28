<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Services\ProgressionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProgressResetController extends Controller
{
    public function store(Request $request, ProgressionService $progression): RedirectResponse
    {
        $learner = $progression->currentLearner();
        $courseSlug = $request->string('course')->toString();

        $course = $courseSlug !== ''
            ? Course::query()->where('slug', $courseSlug)->first()
            : null;

        $progression->resetProgress($learner, $course);

        $message = $course
            ? "Progress for {$course->title} has been reset."
            : 'All demo learning progress has been reset.';

        return back()->with('status', $message);
    }
}
