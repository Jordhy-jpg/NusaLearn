@php
    $fieldClasses = 'w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-ink focus:border-brand focus:outline-hidden focus:ring-2 focus:ring-brand/20';
@endphp

<x-layouts.app :title="($course->exists ? 'Edit' : 'Create').' Course | Admin | NusaLearn'">
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-3xl font-bold">{{ $course->exists ? 'Edit course' : 'Create course' }}</h1>
        <form class="flex flex-col gap-5 rounded-2xl border border-slate-200 bg-surface p-6" method="post" enctype="multipart/form-data" action="{{ $course->exists ? route('admin.courses.update', $course) : route('admin.courses.store') }}">
            @csrf
            @if ($course->exists) @method('put') @endif
            <label class="grid gap-2 text-sm font-medium">Title<input class="{{ $fieldClasses }}" name="title" value="{{ old('title', $course->title) }}" required>@error('title')<span class="text-red-700">{{ $message }}</span>@enderror</label>
            <label class="grid gap-2 text-sm font-medium">Description<textarea class="{{ $fieldClasses }}" name="description" rows="5" required>{{ old('description', $course->description) }}</textarea>@error('description')<span class="text-red-700">{{ $message }}</span>@enderror</label>
            <div class="grid gap-5 sm:grid-cols-2"><label class="grid gap-2 text-sm font-medium">Subject<select class="{{ $fieldClasses }}" name="subject" required>@foreach ($subjects as $subject)<option value="{{ $subject->value }}" @selected(old('subject', $course->subject?->value) === $subject->value)>{{ $subject->label() }}</option>@endforeach</select></label><label class="grid gap-2 text-sm font-medium">Level<select class="{{ $fieldClasses }}" name="level" required>@foreach ($levels as $level)<option value="{{ $level->value }}" @selected(old('level', $course->level?->value) === $level->value)>{{ $level->label() }}</option>@endforeach</select></label></div>
            <label class="grid gap-2 text-sm font-medium">Thumbnail (JPG, PNG, or WebP, max 2 MB)<input class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-ink file:mr-3 file:rounded-md file:border-0 file:bg-slate-100 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-ink hover:file:bg-slate-200" type="file" name="thumbnail" accept="image/jpeg,image/png,image/webp">@error('thumbnail')<span class="text-red-700">{{ $message }}</span>@enderror</label>
            <label class="flex items-center gap-2 text-sm font-medium"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $course->is_published))> Published</label>
            <div class="flex gap-3"><button class="rounded-lg bg-brand px-4 py-2 font-semibold text-white hover:bg-brand-hover transition-colors cursor-pointer">Save course</button><a class="rounded-lg border border-slate-300 px-4 py-2 hover:bg-slate-50 transition-colors" href="{{ route('admin.courses.index') }}" wire:navigate>Cancel</a></div>
        </form>
    </div>
</x-layouts.app>
