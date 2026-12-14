<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CourseLevel;
use App\Enums\CourseSubject;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveCourseRequest;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(): View
    {
        return view('admin.courses.index', ['courses' => Course::withCount('learningMaterials')->orderBy('title')->paginate(20)]);
    }

    public function create(): View
    {
        return view('admin.courses.form', ['course' => new Course, 'subjects' => CourseSubject::cases(), 'levels' => CourseLevel::cases()]);
    }

    public function store(SaveCourseRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $thumbnail = $request->file('thumbnail');
        unset($data['thumbnail']);
        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['is_published'] = $request->boolean('is_published');
        $data['created_by'] = $request->user()->id;
        if ($thumbnail instanceof UploadedFile) {
            $data['thumbnail_path'] = $thumbnail->store('thumbnails', 'public');
        }

        Course::create($data);

        return to_route('admin.courses.index')->with('status', 'Course created.');
    }

    public function edit(Course $course): View
    {
        return view('admin.courses.form', ['course' => $course, 'subjects' => CourseSubject::cases(), 'levels' => CourseLevel::cases()]);
    }

    public function update(SaveCourseRequest $request, Course $course): RedirectResponse
    {
        $data = $request->validated();
        $thumbnail = $request->file('thumbnail');
        unset($data['thumbnail']);
        $data['slug'] = $this->uniqueSlug($data['title'], $course->id);
        $data['is_published'] = $request->boolean('is_published');

        if ($thumbnail instanceof UploadedFile) {
            $newPath = $thumbnail->store('thumbnails', 'public');
            $data['thumbnail_path'] = $newPath;
        }

        $oldPath = $course->thumbnail_path;
        $course->update($data);
        if ($thumbnail instanceof UploadedFile && $oldPath) {
            Storage::disk('public')->delete($oldPath);
        }

        return to_route('admin.courses.index')->with('status', 'Course updated.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        $thumbnailPath = $course->thumbnail_path;
        $stepImagePaths = $course->steps()->whereNotNull('image_path')->pluck('image_path');
        DB::transaction(fn () => $course->delete());
        Storage::disk('public')->delete(array_filter([$thumbnailPath, ...$stepImagePaths->all()]));

        return to_route('admin.courses.index')->with('status', 'Course deleted.');
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'course';
        $slug = $base;
        $suffix = 2;
        while (Course::where('slug', $slug)->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
