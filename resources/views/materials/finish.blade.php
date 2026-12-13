<x-layouts.app :title="'Completed ' . $material->title . ' — NusaLearn'">
    <div class="mx-auto max-w-2xl">
        <article class="flex flex-col gap-6 rounded-2xl border border-slate-200 bg-surface p-8 text-center">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-emerald-100 text-success">
                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </div>

            <div class="flex flex-col gap-2">
                <span class="text-sm font-semibold text-success">Material completed</span>
                <h1 class="text-2xl font-bold text-ink sm:text-3xl">{{ $material->title }}</h1>
                <p class="text-sm leading-relaxed text-muted">
                    You finished all steps in this learning material from <span class="font-medium text-ink">{{ $course->title }}</span>.
                </p>
            </div>

            @if ($courseSummary['is_completed'])
                <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
                    <p class="text-sm font-bold text-amber-accent">Course Completed</p>
                    <p class="mt-1 text-sm text-amber-900">
                        You have completed every learning material in {{ $course->title }}.
                    </p>
                </div>
            @else
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-left">
                    <div class="flex items-center justify-between text-xs font-medium text-muted">
                        <span>Course progress: {{ $courseSummary['completed_materials'] }} of {{ $courseSummary['total_materials'] }} materials</span>
                        <span class="font-semibold text-ink">{{ $courseSummary['percentage'] }}%</span>
                    </div>
                    <x-progress-bar :value="$courseSummary['percentage']" size="sm" class="mt-2" />
                </div>
            @endif

            <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                @if ($nextMaterial)
                    <a
                        href="{{ route('materials.show', [$course, $nextMaterial]) }}"
                        wire:navigate
                        class="inline-flex items-center justify-center rounded-xl bg-brand px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-hover transition-colors"
                    >
                        Next material: {{ $nextMaterial->title }}
                    </a>
                @endif

                <a
                    href="{{ route('dashboard') }}"
                    wire:navigate
                    class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-surface px-5 py-2.5 text-sm font-semibold text-ink hover:bg-slate-50 transition-colors"
                >
                    Back to dashboard
                </a>

                <a
                    href="{{ route('catalog.index') }}"
                    wire:navigate
                    class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-surface px-5 py-2.5 text-sm font-semibold text-ink hover:bg-slate-50 transition-colors"
                >
                    Back to catalog
                </a>
            </div>
        </article>
    </div>
</x-layouts.app>
