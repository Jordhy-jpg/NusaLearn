@php
    $selectedType = old('type', $step->type?->value ?? 'content');
    $isMultipleChoice = $selectedType === 'multiple_choice';
    $fieldClasses = 'w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-ink focus:border-brand focus:outline-hidden focus:ring-2 focus:ring-brand/20';
@endphp

<x-layouts.app :title="($step->exists ? 'Edit' : 'Create').' Step | Admin | NusaLearn'">
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-2 text-3xl font-bold">{{ $step->exists ? 'Edit step' : 'Create step' }}</h1>
        <p class="mb-6 text-muted">{{ $material->title }}</p>

        <form
            class="flex flex-col gap-5 rounded-2xl border border-slate-200 bg-surface p-6"
            method="post"
            enctype="multipart/form-data"
            action="{{ $step->exists ? route('admin.materials.steps.update', [$material, $step]) : route('admin.materials.steps.store', $material) }}"
        >
            @csrf
            @if ($step->exists)
                @method('put')
            @endif

            <label class="grid gap-2 text-sm font-medium">
                Step type
                <select
                    class="{{ $fieldClasses }}"
                    name="type"
                    id="step-type"
                    onchange="window.syncStepTypeFields && window.syncStepTypeFields(this)"
                >
                    @foreach ($types as $type)
                        <option value="{{ $type->value }}" @selected($selectedType === $type->value)>
                            {{ str_replace('_', ' ', ucfirst($type->value)) }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label class="grid gap-2 text-sm font-medium">
                Title
                <input class="{{ $fieldClasses }}" name="title" value="{{ old('title', $step->title) }}" required>
                @error('title')<span class="text-red-700">{{ $message }}</span>@enderror
            </label>

            <label data-content @if ($isMultipleChoice) hidden @endif class="grid gap-2 text-sm font-medium">
                Markdown content
                <textarea class="{{ $fieldClasses }}" name="body" rows="8" @disabled($isMultipleChoice)>{{ old('body', $step->body) }}</textarea>
                @error('body')<span class="text-red-700">{{ $message }}</span>@enderror
            </label>

            <label data-content @if ($isMultipleChoice) hidden @endif class="grid gap-2 text-sm font-medium">
                YouTube URL
                <input class="{{ $fieldClasses }}" type="url" name="video_url" value="{{ old('video_url', $step->video_url) }}" @disabled($isMultipleChoice)>
                @error('video_url')<span class="text-red-700">{{ $message }}</span>@enderror
            </label>

            <label class="grid gap-2 text-sm font-medium">
                Illustration (JPG, PNG, or WebP, max 2 MB)
                <input class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-ink file:mr-3 file:rounded-md file:border-0 file:bg-slate-100 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-ink hover:file:bg-slate-200" type="file" name="image" accept="image/jpeg,image/png,image/webp">
                @error('image')<span class="text-red-700">{{ $message }}</span>@enderror
            </label>

            <div data-multiple-choice @if (! $isMultipleChoice) hidden @endif class="flex flex-col gap-4">
                <label class="grid gap-2 text-sm font-medium">
                    Question
                    <textarea class="{{ $fieldClasses }}" name="question_prompt" @disabled(! $isMultipleChoice)>{{ old('question_prompt', $step->question_prompt) }}</textarea>
                    @error('question_prompt')<span class="text-red-700">{{ $message }}</span>@enderror
                </label>

                <fieldset class="grid gap-3">
                    <legend class="text-sm font-medium">Options</legend>
                    @php($options = old('options', $step->options ?: ['', '', '', '']))
                    @for ($index = 0; $index < 4; $index++)
                        <label class="flex items-center gap-2">
                            <input
                                type="radio"
                                name="correct_option_index"
                                value="{{ $index }}"
                                @checked((string) old('correct_option_index', $step->correct_option_index) === (string) $index)
                                @disabled(! $isMultipleChoice)
                            >
                            <input
                                class="flex-1 rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-ink focus:border-brand focus:outline-hidden focus:ring-2 focus:ring-brand/20"
                                name="options[]"
                                value="{{ $options[$index] ?? '' }}"
                                placeholder="Option {{ $index + 1 }}"
                                @required($index < 2)
                                @disabled(! $isMultipleChoice)
                            >
                        </label>
                    @endfor
                    @error('options')<span class="text-red-700">{{ $message }}</span>@enderror
                    @error('correct_option_index')<span class="text-red-700">{{ $message }}</span>@enderror
                </fieldset>

                <label class="grid gap-2 text-sm font-medium">
                    Explanation
                    <textarea class="{{ $fieldClasses }}" name="explanation" @disabled(! $isMultipleChoice)>{{ old('explanation', $step->explanation) }}</textarea>
                    @error('explanation')<span class="text-red-700">{{ $message }}</span>@enderror
                </label>
            </div>

            <div class="flex gap-3">
                <button class="rounded-lg bg-brand px-4 py-2 font-semibold text-white hover:bg-brand-hover transition-colors cursor-pointer">Save step</button>
                <a class="rounded-lg border border-slate-300 px-4 py-2 hover:bg-slate-50 transition-colors" href="{{ route('admin.materials.steps.index', $material) }}" wire:navigate>Cancel</a>
            </div>
        </form>

        <script>
            window.syncStepTypeFields = (select) => {
                if (!select) {
                    return;
                }
                const isMultipleChoice = select.value === 'multiple_choice';
                document.querySelectorAll('[data-multiple-choice]').forEach((element) => {
                    element.hidden = !isMultipleChoice;
                    element.querySelectorAll('input, textarea, select').forEach((control) => {
                        control.disabled = !isMultipleChoice;
                    });
                });
                document.querySelectorAll('[data-content]').forEach((element) => {
                    element.hidden = isMultipleChoice;
                    element.querySelectorAll('input, textarea, select').forEach((control) => {
                        control.disabled = isMultipleChoice;
                    });
                });
            };
            window.syncStepTypeFields(document.getElementById('step-type'));
        </script>
    </div>
</x-layouts.app>
