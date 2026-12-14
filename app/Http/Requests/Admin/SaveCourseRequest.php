<?php

namespace App\Http\Requests\Admin;

use App\Enums\CourseLevel;
use App\Enums\CourseSubject;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $course = $this->route('course');

        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'subject' => ['required', Rule::enum(CourseSubject::class)],
            'level' => ['required', Rule::enum(CourseLevel::class)],
            'is_published' => ['sometimes', 'boolean'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
