<x-layouts.app title="Steps | Admin | NusaLearn">
    <div class="flex flex-col gap-6">
        <div class="flex items-center justify-between gap-4">
            <div>
                <a class="text-sm text-brand" href="{{ route('admin.courses.materials.index', $material->course) }}" wire:navigate>
                    {{ $material->course->title }} materials
                </a>
                <h1 class="mt-2 text-3xl font-bold">{{ $material->title }} steps</h1>
            </div>
            <a class="rounded-lg bg-brand px-4 py-2 font-semibold text-white" href="{{ route('admin.materials.steps.create', $material) }}" wire:navigate>
                Add step
            </a>
        </div>

        <ol class="flex flex-col gap-3">
            @forelse ($steps as $step)
                <li class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-slate-200 bg-surface p-4">
                    <div>
                        <p class="font-semibold">{{ $step->order }}. {{ $step->title }}</p>
                        <p class="text-sm capitalize text-muted">{{ str_replace('_', ' ', $step->type->value) }}</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <form method="post" action="{{ route('admin.materials.steps.move', [$material, $step, 'up']) }}">
                            @csrf
                            <button aria-label="Move up" @disabled($loop->first)>↑</button>
                        </form>
                        <form method="post" action="{{ route('admin.materials.steps.move', [$material, $step, 'down']) }}">
                            @csrf
                            <button aria-label="Move down" @disabled($loop->last)>↓</button>
                        </form>
                        <a class="text-brand" href="{{ route('admin.materials.steps.edit', [$material, $step]) }}" wire:navigate>Edit</a>
                        <form method="post" action="{{ route('admin.materials.steps.destroy', [$material, $step]) }}" onsubmit="return confirm('Delete this step?')">
                            @csrf
                            @method('delete')
                            <button class="text-red-700">Delete</button>
                        </form>
                    </div>
                </li>
            @empty
                <li class="rounded-xl border border-slate-200 bg-surface p-5 text-muted">No steps yet.</li>
            @endforelse
        </ol>
    </div>
</x-layouts.app>
