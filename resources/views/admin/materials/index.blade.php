<x-layouts.app title="Materials | Admin | NusaLearn">
    <div class="flex flex-col gap-6">
        <div class="flex items-center justify-between gap-4">
            <div>
                <a class="text-sm text-brand" href="{{ route('admin.courses.index') }}" wire:navigate>Courses</a>
                <h1 class="mt-2 text-3xl font-bold">{{ $course->title }} materials</h1>
            </div>
            <a class="rounded-lg bg-brand px-4 py-2 font-semibold text-white" href="{{ route('admin.courses.materials.create', $course) }}" wire:navigate>Add material</a>
        </div>
        <ol class="flex flex-col gap-3">
            @forelse ($materials as $material)
                <li class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-slate-200 bg-surface p-4">
                    <div>
                        <p class="font-semibold">{{ $material->order }}. {{ $material->title }}</p>
                        <p class="text-sm text-muted">
                            {{ $material->steps_count }} steps ·
                            <a class="text-brand" href="{{ route('admin.materials.steps.index', $material) }}" wire:navigate>Manage steps</a>
                        </p>
                    </div>
                    <div class="flex items-center gap-3">
                        <form method="post" action="{{ route('admin.courses.materials.move', [$course, $material, 'up']) }}">@csrf<button aria-label="Move up" @disabled($loop->first)>↑</button></form>
                        <form method="post" action="{{ route('admin.courses.materials.move', [$course, $material, 'down']) }}">@csrf<button aria-label="Move down" @disabled($loop->last)>↓</button></form>
                        <a class="text-brand" href="{{ route('admin.courses.materials.edit', [$course, $material]) }}" wire:navigate>Edit</a>
                        <form method="post" action="{{ route('admin.courses.materials.destroy', [$course, $material]) }}" onsubmit="return confirm('Delete this material and its steps?')">
                            @csrf
                            @method('delete')
                            <button class="text-red-700">Delete</button>
                        </form>
                    </div>
                </li>
            @empty
                <li class="rounded-xl border border-slate-200 bg-surface p-5 text-muted">No learning materials yet.</li>
            @endforelse
        </ol>
    </div>
</x-layouts.app>
