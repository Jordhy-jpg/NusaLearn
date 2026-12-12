<?php

namespace App\Services;

use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\LearningMaterial;
use App\Models\Step;
use App\Models\User;
use App\Models\UserMaterialProgress;
use App\Models\UserStepProgress;
use Illuminate\Support\Facades\Auth;

class ProgressionService
{
    public function currentLearner(): User
    {
        $authenticated = Auth::user();
        if ($authenticated instanceof User) {
            return $authenticated;
        }

        abort(401);
    }

    public function ensureEnrolled(User $user, Course $course): CourseEnrollment
    {
        return CourseEnrollment::firstOrCreate(
            [
                'user_id' => $user->id,
                'course_id' => $course->id,
            ],
            [
                'enrolled_at' => now(),
            ]
        );
    }

    /**
     * @return array<int, int>
     */
    public function completedMaterialIds(User $user, Course $course): array
    {
        return UserMaterialProgress::query()
            ->where('user_id', $user->id)
            ->whereIn('learning_material_id', $course->learningMaterials()->select('id'))
            ->pluck('learning_material_id')
            ->map(fn (mixed $id): int => (int) $id)
            ->all();
    }

    /**
     * @return array<int, int>
     */
    public function completedStepIds(User $user, LearningMaterial $material): array
    {
        return UserStepProgress::query()
            ->where('user_id', $user->id)
            ->whereNotNull('completed_at')
            ->whereIn('step_id', $material->steps()->select('id'))
            ->pluck('step_id')
            ->map(fn (mixed $id): int => (int) $id)
            ->all();
    }

    public function isMaterialUnlocked(User $user, LearningMaterial $material): bool
    {
        if ($this->isMaterialCompleted($user, $material)) {
            return true;
        }

        $previousMaterial = LearningMaterial::query()
            ->where('course_id', $material->course_id)
            ->where('order', '<', $material->order)
            ->orderByDesc('order')
            ->first();

        if (! $previousMaterial) {
            return true;
        }

        return $this->isMaterialCompleted($user, $previousMaterial);
    }

    public function isStepUnlocked(User $user, Step $step): bool
    {
        if ($this->isStepCompleted($user, $step)) {
            return true;
        }

        $material = $step->learningMaterial;

        if (! $this->isMaterialUnlocked($user, $material)) {
            return false;
        }

        $previousStep = $this->previousStep($step);
        if (! $previousStep) {
            return true;
        }

        return $this->isStepCompleted($user, $previousStep);
    }

    public function isMaterialCompleted(User $user, LearningMaterial $material): bool
    {
        return UserMaterialProgress::query()
            ->where('user_id', $user->id)
            ->where('learning_material_id', $material->id)
            ->exists();
    }

    public function isStepCompleted(User $user, Step $step): bool
    {
        return UserStepProgress::query()
            ->where('user_id', $user->id)
            ->where('step_id', $step->id)
            ->whereNotNull('completed_at')
            ->exists();
    }

    public function firstIncompleteStep(User $user, LearningMaterial $material): ?Step
    {
        $steps = $material->steps()->orderBy('order')->get();
        if ($steps->isEmpty()) {
            return null;
        }

        $completedIds = $this->completedStepIds($user, $material);

        return $steps->first(fn (Step $step): bool => ! in_array($step->id, $completedIds, true))
            ?? $steps->first();
    }

    public function nextStep(Step $step): ?Step
    {
        return Step::query()
            ->where('learning_material_id', $step->learning_material_id)
            ->where('order', '>', $step->order)
            ->orderBy('order')
            ->first();
    }

    public function previousStep(Step $step): ?Step
    {
        return Step::query()
            ->where('learning_material_id', $step->learning_material_id)
            ->where('order', '<', $step->order)
            ->orderByDesc('order')
            ->first();
    }

    public function nextMaterial(LearningMaterial $material): ?LearningMaterial
    {
        return LearningMaterial::query()
            ->where('course_id', $material->course_id)
            ->where('order', '>', $material->order)
            ->orderBy('order')
            ->first();
    }

    public function completeContentStep(User $user, Step $step): void
    {
        $material = $step->learningMaterial;
        $this->ensureEnrolled($user, $material->course);

        $progress = UserStepProgress::firstOrNew([
            'user_id' => $user->id,
            'step_id' => $step->id,
        ]);

        if ($progress->completed_at === null) {
            $progress->completed_at = now();
            $progress->save();
        }

        $this->syncMaterialAndCourseCompletion($user, $material);
    }

    /**
     * @return array{correct: bool, attempts: int, explanation: ?string}
     */
    public function submitMultipleChoiceAnswer(User $user, Step $step, int $selectedOptionIndex): array
    {
        $material = $step->learningMaterial;
        $this->ensureEnrolled($user, $material->course);

        $progress = UserStepProgress::firstOrNew(
            [
                'user_id' => $user->id,
                'step_id' => $step->id,
            ],
            [
                'attempts_count' => 0,
            ]
        );

        $progress->attempts_count = ($progress->attempts_count ?? 0) + 1;
        $isCorrect = $selectedOptionIndex === $step->correct_option_index;

        if ($isCorrect && $progress->completed_at === null) {
            $progress->completed_at = now();
        }

        $progress->save();

        if ($isCorrect) {
            $this->syncMaterialAndCourseCompletion($user, $material);
        }

        return [
            'correct' => $isCorrect,
            'attempts' => $progress->attempts_count,
            'explanation' => $isCorrect ? $step->explanation : null,
        ];
    }

    public function syncMaterialAndCourseCompletion(User $user, LearningMaterial $material): void
    {
        $totalSteps = $material->steps()->count();
        $completedSteps = count($this->completedStepIds($user, $material));

        if ($totalSteps > 0 && $completedSteps >= $totalSteps) {
            UserMaterialProgress::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'learning_material_id' => $material->id,
                ],
                [
                    'completed_at' => now(),
                ]
            );
        }

        $course = $material->course;
        $totalMaterials = $course->learningMaterials()->count();
        $completedMaterials = count($this->completedMaterialIds($user, $course));

        if ($totalMaterials > 0 && $completedMaterials >= $totalMaterials) {
            $enrollment = $this->ensureEnrolled($user, $course);
            if ($enrollment->completed_at === null) {
                $enrollment->completed_at = now();
                $enrollment->save();
            }
        }
    }

    /**
     * @return array{
     *     completed_steps: int,
     *     total_steps: int,
     *     percentage: int,
     *     completed_materials: int,
     *     total_materials: int,
     *     is_enrolled: bool,
     *     is_completed: bool,
     *     next_material: ?LearningMaterial,
     *     next_step: ?Step
     * }
     */
    public function courseProgressSummary(User $user, Course $course): array
    {
        $materials = $course->learningMaterials()->with('steps')->orderBy('order')->get();
        $totalMaterials = $materials->count();
        $allSteps = $materials->flatMap->steps;
        $totalSteps = $allSteps->count();

        $completedMaterialIds = UserMaterialProgress::query()
            ->where('user_id', $user->id)
            ->whereIn('learning_material_id', $materials->pluck('id'))
            ->pluck('learning_material_id')
            ->map(fn (mixed $id): int => (int) $id)
            ->all();

        $completedStepIds = UserStepProgress::query()
            ->where('user_id', $user->id)
            ->whereNotNull('completed_at')
            ->whereIn('step_id', $allSteps->pluck('id'))
            ->pluck('step_id')
            ->map(fn (mixed $id): int => (int) $id)
            ->all();

        $enrollment = CourseEnrollment::query()
            ->where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->first();

        $completedStepsCount = count($completedStepIds);
        $percentage = $totalSteps > 0 ? (int) round(($completedStepsCount / $totalSteps) * 100) : 0;

        $nextMaterial = $materials->first(
            fn (LearningMaterial $material): bool => ! in_array($material->id, $completedMaterialIds, true)
        ) ?? $materials->first();

        $nextStep = null;
        if ($nextMaterial) {
            $nextStep = $nextMaterial->steps->first(
                fn (Step $step): bool => ! in_array($step->id, $completedStepIds, true)
            ) ?? $nextMaterial->steps->first();
        }

        return [
            'completed_steps' => $completedStepsCount,
            'total_steps' => $totalSteps,
            'percentage' => $percentage,
            'completed_materials' => count($completedMaterialIds),
            'total_materials' => $totalMaterials,
            'is_enrolled' => $enrollment !== null,
            'is_completed' => $enrollment?->completed_at !== null,
            'next_material' => $nextMaterial,
            'next_step' => $nextStep,
        ];
    }

    /**
     * Return progress for an authenticated learner or an empty public preview summary.
     *
     * @return array{completed_steps: int, total_steps: int, percentage: int, completed_materials: int, total_materials: int, is_enrolled: bool, is_completed: bool, next_material: ?LearningMaterial, next_step: ?Step}
     */
    public function courseProgressSummaryFor(?User $user, Course $course): array
    {
        if ($user !== null) {
            return $this->courseProgressSummary($user, $course);
        }

        $materials = $course->learningMaterials()->with('steps')->orderBy('order')->get();
        $nextMaterial = $materials->first();

        return [
            'completed_steps' => 0,
            'total_steps' => $materials->sum(fn (LearningMaterial $material): int => $material->steps->count()),
            'percentage' => 0,
            'completed_materials' => 0,
            'total_materials' => $materials->count(),
            'is_enrolled' => false,
            'is_completed' => false,
            'next_material' => $nextMaterial,
            'next_step' => $nextMaterial?->steps->first(),
        ];
    }

    /**
     * @return ?array{
     *     course: Course,
     *     material: LearningMaterial,
     *     step: Step,
     *     summary: array{
     *         completed_steps: int,
     *         total_steps: int,
     *         percentage: int,
     *         completed_materials: int,
     *         total_materials: int,
     *         is_enrolled: bool,
     *         is_completed: bool,
     *         next_material: ?LearningMaterial,
     *         next_step: ?Step
     *     }
     * }
     */
    public function continueLearningTarget(User $user): ?array
    {
        $enrollments = CourseEnrollment::query()
            ->with('course')
            ->where('user_id', $user->id)
            ->whereNull('completed_at')
            ->orderByDesc('updated_at')
            ->get();

        foreach ($enrollments as $enrollment) {
            if (! $enrollment->course || ! $enrollment->course->is_published) {
                continue;
            }

            $summary = $this->courseProgressSummary($user, $enrollment->course);
            if ($summary['next_material'] && $summary['next_step']) {
                return [
                    'course' => $enrollment->course,
                    'material' => $summary['next_material'],
                    'step' => $summary['next_step'],
                    'summary' => $summary,
                ];
            }
        }

        return null;
    }

    public function resetProgress(User $user, ?Course $course = null): void
    {
        if ($course === null) {
            UserStepProgress::query()->where('user_id', $user->id)->delete();
            UserMaterialProgress::query()->where('user_id', $user->id)->delete();
            CourseEnrollment::query()->where('user_id', $user->id)->delete();

            return;
        }

        $materialIds = $course->learningMaterials()->pluck('id');
        $stepIds = Step::query()->whereIn('learning_material_id', $materialIds)->pluck('id');

        UserStepProgress::query()
            ->where('user_id', $user->id)
            ->whereIn('step_id', $stepIds)
            ->delete();

        UserMaterialProgress::query()
            ->where('user_id', $user->id)
            ->whereIn('learning_material_id', $materialIds)
            ->delete();

        CourseEnrollment::query()
            ->where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->delete();
    }
}
