<?php

namespace App\Models;

use App\Enums\StepType;
use Database\Factories\StepFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'learning_material_id',
    'type',
    'title',
    'order',
    'body',
    'image_path',
    'video_url',
    'question_prompt',
    'options',
    'correct_option_index',
    'explanation',
])]
class Step extends Model
{
    /** @use HasFactory<StepFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => StepType::class,
            'order' => 'integer',
            'options' => 'array',
            'correct_option_index' => 'integer',
        ];
    }

    public function learningMaterial(): BelongsTo
    {
        return $this->belongsTo(LearningMaterial::class);
    }

    public function userProgress(): HasMany
    {
        return $this->hasMany(UserStepProgress::class);
    }

    public function isContent(): bool
    {
        return $this->type === StepType::Content;
    }

    public function isMultipleChoice(): bool
    {
        return $this->type === StepType::MultipleChoice;
    }
}
