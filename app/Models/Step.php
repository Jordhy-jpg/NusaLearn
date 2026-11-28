<?php

namespace App\Models;

use App\Enums\StepType;
use Database\Factories\StepFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Step extends Model
{
    /** @use HasFactory<StepFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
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
    ];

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

    public function renderedBody(): string
    {
        if (blank($this->body)) {
            return '';
        }

        return Str::markdown($this->body, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);
    }

    public function youtubeEmbedUrl(): ?string
    {
        if (blank($this->video_url)) {
            return null;
        }

        $pattern = '/(?:youtube\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/';
        if (preg_match($pattern, $this->video_url, $matches) !== 1) {
            return null;
        }

        return 'https://www.youtube-nocookie.com/embed/'.$matches[1];
    }
}
