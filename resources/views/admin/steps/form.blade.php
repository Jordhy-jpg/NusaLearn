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
                    class="rounded-lg border-slate-300"
                    name="type"
                    id="step-type"
                    onchange="document.querySelectorAll('[data-multiple-choice]').forEach((element)=>element.hidden=this.value!=='multiple_choice');document.querySelectorAll('[data-content]').forEach((element)=>element.hidden=this.value!=='content')"
                >
                    @foreach ($types as $type)
                        <option value="{{ $type->value }}" @selected(old('type', $step->type?->value ?? 'content') === $type->value)>
                            {{ str_replace('_', ' ', ucfirst($type->value)) }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label class="grid gap-2 text-sm font-medium">
                Title
                <input class="rounded-lg border-slate-300" name="title" value="{{ old('title', $step->title) }}" required>
                @error('title')<span class="text-red-700">{{ $message }}</span>@enderror
            </label>

            <label data-content class="grid gap-2 text-sm font-medium">
                Markdown content
                <textarea class="rounded-lg border-slate-300" name="body" rows="8">{{ old('body', $step->body) }}</textarea>
                @error('body')<span class="text-red-700">{{ $message }}</span>@enderror
            </label>

            <label data-content class="grid gap-2 text-sm font-medium">
                YouTube URL
                <input class="rounded-lg border-slate-300" type="url" name="video_url" value="{{ old('video_url', $step->video_url) }}">
                @error('video_url')<span class="text-red-700">{{ $message }}</span>@enderror
            </label>

            <label class="grid gap-2 text-sm font-medium">
                Illustration (JPG, PNG, or WebP, max 2 MB)
                <input class="rounded-lg border-slate-300" type="file" name="image" accept="image/jpeg,image/png,image/webp">
                @error('image')<span class="text-red-700">{{ $message }}</span>@enderror
            </label>

            <div data-multiple-choice class="flex flex-col gap-4">
                <label class="grid gap-2 text-sm font-medium">
                    Question
                    <textarea class="rounded-lg border-slate-300" name="question_prompt">{{ old('question_prompt', $step->question_prompt) }}</textarea>
                    @error('question_prompt')<span class="text-red-700">{{ $message }}</span>@enderror
                </label>

                <fieldset class="grid gap-3">
                    <legend class="text-sm font-medium">Options</legend>
                    @php($options = old('options', $step->options ?: ['', '', '', '']))
                    @for ($index = 0; $index < 4; $index++)
                        <label class="flex gap-2">
                            <input
                                type="radio"
                                name="correct_option_index"
                                value="{{ $index }}"
                                @checked((string) old('correct_option_index', $step->correct_option_index) === (string) $index)
                            >
                            <input
                                class="flex-1 rounded-lg border-slate-300"
                                name="options[]"
                                value="{{ $options[$index] ?? '' }}"
                                placeholder="Option {{ $index + 1 }}"
                                @required($index < 2)
                            >
                        </label>
                    @endfor
                    @error('options')<span class="text-red-700">{{ $message }}</span>@enderror
                    @error('correct_option_index')<span class="text-red-700">{{ $message }}</span>@enderror
                </fieldset>

                <label class="grid gap-2 text-sm font-medium">
                    Explanation
                    <textarea class="rounded-lg border-slate-300" name="explanation">{{ old('explanation', $step->explanation) }}</textarea>
                    @error('explanation')<span class="text-red-700">{{ $message }}</span>@enderror
                </label>
            </div>

            <div class="flex gap-3">
                <button class="rounded-lg bg-brand px-4 py-2 font-semibold text-white">Save step</button>
                <a class="rounded-lg border border-slate-300 px-4 py-2" href="{{ route('admin.materials.steps.index', $material) }}" wire:navigate>Cancel</a>
            </div>
        </form>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const select = document.getElementById('step-type');
                select.dispatchEvent(new Event('change'));
            });
        </script>
    </div>
</x-layouts.app>
