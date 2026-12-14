<x-layouts.app :title="($course->exists ? 'Edit' : 'Create').' Course | Admin | NusaLearn'">
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-3xl font-bold">{{ $course->exists ? 'Edit course' : 'Create course' }}</h1>
        <form class="flex flex-col gap-5 rounded-2xl border border-slate-200 bg-surface p-6" method="post" enctype="multipart/form-data" action="{{ $course->exists ? route('admin.courses.update', $course) : route('admin.courses.store') }}">
            @csrf
            @if ($course->exists) @method('put') @endif
            <label class="grid gap-2 text-sm font-medium">Title<input class="rounded-lg border-slate-300" name="title" value="{{ old('title', $course->title) }}" required>@error('title')<span class="text-red-700">{{ $message }}</span>@enderror</label>
            <label class="grid gap-2 text-sm font-medium">Description<textarea class="rounded-lg border-slate-300" name="description" rows="5" required>{{ old('description', $course->description) }}</textarea>@error('description')<span class="text-red-700">{{ $message }}</span>@enderror</label>
            <div class="grid gap-5 sm:grid-cols-2"><label class="grid gap-2 text-sm font-medium">Subject<select class="rounded-lg border-slate-300" name="subject" required>@foreach ($subjects as $subject)<option value="{{ $subject->value }}" @selected(old('subject', $course->subject?->value) === $subject->value)>{{ $subject->label() }}</option>@endforeach</select></label><label class="grid gap-2 text-sm font-medium">Level<select class="rounded-lg border-slate-300" name="level" required>@foreach ($levels as $level)<option value="{{ $level->value }}" @selected(old('level', $course->level?->value) === $level->value)>{{ $level->label() }}</option>@endforeach</select></label></div>
            <label class="grid gap-2 text-sm font-medium">Thumbnail (JPG, PNG, or WebP, max 2 MB)<input class="rounded-lg border-slate-300" type="file" name="thumbnail" accept="image/jpeg,image/png,image/webp">@error('thumbnail')<span class="text-red-700">{{ $message }}</span>@enderror</label>
            <label class="flex items-center gap-2 text-sm font-medium"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $course->is_published))> Published</label>
            <div class="flex gap-3"><button class="rounded-lg bg-brand px-4 py-2 font-semibold text-white">Save course</button><a class="rounded-lg border border-slate-300 px-4 py-2" href="{{ route('admin.courses.index') }}" wire:navigate>Cancel</a></div>
        </form>
    </div>
</x-layouts.app>
