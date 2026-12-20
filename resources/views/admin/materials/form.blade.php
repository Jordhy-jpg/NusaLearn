@php
    $fieldClasses = 'w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-ink focus:border-brand focus:outline-hidden focus:ring-2 focus:ring-brand/20';
@endphp

<x-layouts.app :title="($material->exists ? 'Edit' : 'Create').' Material | Admin | NusaLearn'">
    <div class="mx-auto max-w-3xl"><h1 class="mb-6 text-3xl font-bold">{{ $material->exists ? 'Edit material' : 'Create material' }}</h1>
        <form class="flex flex-col gap-5 rounded-2xl border border-slate-200 bg-surface p-6" method="post" action="{{ $material->exists ? route('admin.courses.materials.update', [$course, $material]) : route('admin.courses.materials.store', $course) }}">@csrf @if ($material->exists) @method('put') @endif
            <label class="grid gap-2 text-sm font-medium">Title<input class="{{ $fieldClasses }}" name="title" value="{{ old('title', $material->title) }}" required>@error('title')<span class="text-red-700">{{ $message }}</span>@enderror</label>
            <label class="grid gap-2 text-sm font-medium">Description<textarea class="{{ $fieldClasses }}" name="description" rows="4" required>{{ old('description', $material->description) }}</textarea>@error('description')<span class="text-red-700">{{ $message }}</span>@enderror</label>
            <fieldset class="grid gap-3"><legend class="text-sm font-medium">Learning objectives</legend>@foreach (old('learning_objectives', $material->learning_objectives ?: ['']) as $objective)<input class="{{ $fieldClasses }}" name="learning_objectives[]" value="{{ $objective }}" placeholder="Learning objective" required>@endforeach<button class="w-fit text-sm font-medium text-brand hover:text-brand-hover cursor-pointer" type="button" onclick="const input=document.createElement('input');input.name='learning_objectives[]';input.required=true;input.placeholder='Learning objective';input.className='{{ $fieldClasses }}';this.before(input)">Add objective</button>@error('learning_objectives')<span class="text-red-700">{{ $message }}</span>@enderror</fieldset>
            <div class="flex gap-3"><button class="rounded-lg bg-brand px-4 py-2 font-semibold text-white hover:bg-brand-hover transition-colors cursor-pointer">Save material</button><a class="rounded-lg border border-slate-300 px-4 py-2 hover:bg-slate-50 transition-colors" href="{{ route('admin.courses.materials.index', $course) }}" wire:navigate>Cancel</a></div>
        </form>
    </div>
</x-layouts.app>
