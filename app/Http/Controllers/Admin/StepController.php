<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StepType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveStepRequest;
use App\Models\LearningMaterial;
use App\Models\Step;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class StepController extends Controller
{
    public function index(LearningMaterial $material): View
    {
        return view('admin.steps.index', ['material' => $material, 'steps' => $material->steps()->get()]);
    }

    public function create(LearningMaterial $material): View
    {
        return view('admin.steps.form', ['material' => $material, 'step' => new Step, 'types' => StepType::cases()]);
    }

    public function store(SaveStepRequest $request, LearningMaterial $material): RedirectResponse
    {
        $data = $this->stepData($request);
        $data['order'] = ((int) $material->steps()->max('order')) + 1;
        $material->steps()->create($data);

        return to_route('admin.materials.steps.index', $material)->with('status', 'Step created.');
    }

    public function edit(LearningMaterial $material, Step $step): View
    {
        abort_unless($step->learning_material_id === $material->id, 404);

        return view('admin.steps.form', ['material' => $material, 'step' => $step, 'types' => StepType::cases()]);
    }

    public function update(SaveStepRequest $request, LearningMaterial $material, Step $step): RedirectResponse
    {
        abort_unless($step->learning_material_id === $material->id, 404);
        $data = $this->stepData($request);
        $oldImagePath = $step->image_path;
        $step->update($data);
        if (isset($data['image_path']) && $oldImagePath) {
            Storage::disk('public')->delete($oldImagePath);
        }

        return to_route('admin.materials.steps.index', $material)->with('status', 'Step updated.');
    }

    public function destroy(LearningMaterial $material, Step $step): RedirectResponse
    {
        abort_unless($step->learning_material_id === $material->id, 404);
        DB::transaction(function () use ($material, $step): void {
            $imagePath = $step->image_path;
            $step->delete();
            $this->normalizeOrder($material);
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }
        });

        return to_route('admin.materials.steps.index', $material)->with('status', 'Step deleted.');
    }

    public function move(LearningMaterial $material, Step $step, string $direction): RedirectResponse
    {
        abort_unless($step->learning_material_id === $material->id, 404);
        abort_unless(in_array($direction, ['up', 'down'], true), 404);
        $steps = $material->steps()->get();
        $index = $steps->search(fn (Step $item): bool => $item->is($step));
        $targetIndex = $direction === 'up' ? $index - 1 : $index + 1;
        if ($targetIndex >= 0 && $targetIndex < $steps->count()) {
            DB::transaction(function () use ($steps, $index, $targetIndex, $material): void {
                $first = $steps[$index];
                $second = $steps[$targetIndex];
                $firstOrder = $first->order;
                $secondOrder = $second->order;
                $first->update(['order' => 0]);
                $second->update(['order' => $firstOrder]);
                $first->update(['order' => $secondOrder]);
                $this->normalizeOrder($material);
            });
        }

        return to_route('admin.materials.steps.index', $material);
    }

    private function stepData(SaveStepRequest $request): array
    {
        $data = $request->validated();
        if (isset($data['options']) && is_array($data['options'])) {
            $originalOptions = $data['options'];
            $correctOption = (int) $data['correct_option_index'];
            $data['options'] = array_values(array_filter($originalOptions, fn ($option): bool => filled($option)));
            $data['correct_option_index'] = count(array_filter(array_slice($originalOptions, 0, $correctOption), fn ($option): bool => filled($option)));
        }
        $image = $request->file('image');
        unset($data['image']);
        $data['type'] = $request->string('type')->toString();
        if ($data['type'] === StepType::Content->value) {
            $data = array_merge($data, ['question_prompt' => null, 'options' => null, 'correct_option_index' => null, 'explanation' => null]);
        } else {
            $data = array_merge($data, ['body' => null, 'video_url' => null]);
        }
        if ($image instanceof UploadedFile) {
            $newPath = $image->store('steps', 'public');
            $data['image_path'] = $newPath;
        }

        return $data;
    }

    private function normalizeOrder(LearningMaterial $material): void
    {
        foreach ($material->steps()->orderBy('order')->orderBy('id')->get() as $index => $step) {
            $step->update(['order' => $index + 1]);
        }
    }
}
