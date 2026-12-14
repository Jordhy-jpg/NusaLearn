<?php

namespace App\Http\Requests\Admin;

use App\Enums\StepType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveStepRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'type' => ['required', Rule::enum(StepType::class)],
            'title' => ['required', 'string', 'max:255'],
            'body' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'video_url' => ['nullable', 'url', 'regex:/^(https?:\/\/)?(www\.)?(youtube\.com\/(watch\?.*v=|embed\/|shorts\/)|youtu\.be\/)[A-Za-z0-9_-]{11}([?&].*)?$/'],
            'question_prompt' => ['required_if:type,multiple_choice', 'nullable', 'string'],
            'options' => ['required_if:type,multiple_choice', 'nullable', 'array', 'min:2', 'max:4'],
            'options.*' => ['nullable', 'string', 'max:500'],
            'correct_option_index' => ['required_if:type,multiple_choice', 'nullable', 'integer', 'min:0'],
            'explanation' => ['nullable', 'string'],
        ];
    }

    public function after(): array
    {
        return [function ($validator): void {
            if ($this->input('type') !== StepType::MultipleChoice->value) {
                return;
            }

            $submittedOptions = $this->input('options', []);
            if (! is_array($submittedOptions)) {
                return;
            }
            $options = array_values($submittedOptions);
            if (count($options) < 2 || count($options) > 4) {
                $validator->errors()->add('options', 'Provide between two and four answer options.');
            }
            $correctIndex = filter_var($this->input('correct_option_index'), FILTER_VALIDATE_INT);
            if ($correctIndex === false || ! array_key_exists($correctIndex, $options) || blank($options[$correctIndex])) {
                $validator->errors()->add('correct_option_index', 'Choose a correct answer from the available options.');
            }
        }];
    }
}
