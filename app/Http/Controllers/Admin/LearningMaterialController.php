<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveLearningMaterialRequest;
use App\Models\Course;
use App\Models\LearningMaterial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LearningMaterialController extends Controller
{
    public function index(Course $course): View
    {
        return view('admin.materials.index', ['course' => $course, 'materials' => $course->learningMaterials()->withCount('steps')->get()]);
    }

    public function create(Course $course): View
    {
        return view('admin.materials.form', ['course' => $course, 'material' => new LearningMaterial]);
    }

    public function store(SaveLearningMaterialRequest $request, Course $course): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($course, $data['title']);
        $data['order'] = ((int) $course->learningMaterials()->max('order')) + 1;
        $course->learningMaterials()->create($data);

        return to_route('admin.courses.materials.index', $course)->with('status', 'Learning material created.');
    }

    public function edit(Course $course, LearningMaterial $material): View
    {
        abort_unless($material->course_id === $course->id, 404);

        return view('admin.materials.form', compact('course', 'material'));
    }

    public function update(SaveLearningMaterialRequest $request, Course $course, LearningMaterial $material): RedirectResponse
    {
        abort_unless($material->course_id === $course->id, 404);
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($course, $data['title'], $material->id);
        $material->update($data);

        return to_route('admin.courses.materials.index', $course)->with('status', 'Learning material updated.');
    }

    public function destroy(Course $course, LearningMaterial $material): RedirectResponse
    {
        abort_unless($material->course_id === $course->id, 404);
        $stepImagePaths = $material->steps()->whereNotNull('image_path')->pluck('image_path');
        DB::transaction(function () use ($course, $material): void {
            $material->delete();
            $this->normalizeOrder($course);
        });
        Storage::disk('public')->delete($stepImagePaths->all());

        return to_route('admin.courses.materials.index', $course)->with('status', 'Learning material deleted.');
    }

    public function move(Course $course, LearningMaterial $material, string $direction): RedirectResponse
    {
        abort_unless($material->course_id === $course->id, 404);
        abort_unless(in_array($direction, ['up', 'down'], true), 404);
        $ordered = $course->learningMaterials()->get();
        $index = $ordered->search(fn (LearningMaterial $item): bool => $item->is($material));
        $targetIndex = $direction === 'up' ? $index - 1 : $index + 1;

        if ($targetIndex >= 0 && $targetIndex < $ordered->count()) {
            DB::transaction(function () use ($ordered, $index, $targetIndex): void {
                $first = $ordered[$index];
                $second = $ordered[$targetIndex];
                $firstOrder = $first->order;
                $secondOrder = $second->order;
                $first->update(['order' => 0]);
                $second->update(['order' => $firstOrder]);
                $first->update(['order' => $secondOrder]);
                $this->normalizeOrder($first->course);
            });
        }

        return to_route('admin.courses.materials.index', $course);
    }

    private function normalizeOrder(Course $course): void
    {
        foreach ($course->learningMaterials()->orderBy('order')->orderBy('id')->get() as $index => $material) {
            $material->update(['order' => $index + 1]);
        }
    }

    private function uniqueSlug(Course $course, string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'material';
        $slug = $base;
        $suffix = 2;
        while ($course->learningMaterials()->where('slug', $slug)->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
