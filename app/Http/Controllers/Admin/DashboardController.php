<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\LearningMaterial;
use App\Models\Step;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'counts' => [
                'users' => User::count(),
                'courses' => Course::count(),
                'materials' => LearningMaterial::count(),
                'steps' => Step::count(),
                'enrollments' => CourseEnrollment::count(),
            ],
        ]);
    }
}
