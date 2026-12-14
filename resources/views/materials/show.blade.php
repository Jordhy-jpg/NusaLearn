<x-layouts.app :title="$material->title . ' — ' . $course->title">
    <div class="mx-auto max-w-3xl flex flex-col gap-6">
        <div class="flex items-center gap-2 text-sm text-muted">
            <a href="{{ route('catalog.index') }}" wire:navigate class="hover:text-ink">Catalog</a>
            <span>/</span>
            <a href="{{ route('courses.show', $course) }}" wire:navigate class="hover:text-ink">{{ $course->title }}</a>
            <span>/</span>
            <span class="font-medium text-ink">{{ $material->title }}</span>
        </div>

        <article class="flex flex-col gap-6 rounded-2xl border border-slate-200 bg-surface p-6 sm:p-8">
            <div class="flex flex-col gap-2">
                <div class="flex flex-wrap items-center gap-2 text-xs font-medium">
                    <span class="rounded-full bg-brand-soft px-2.5 py-0.5 text-brand">
                        Material {{ $material->order }}
                    </span>
                    @if ($isCompleted)
                        <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 font-semibold text-success">
                            Completed
                        </span>
                    @elseif (! $isUnlocked)
                        <span class="rounded-full bg-slate-200 px-2.5 py-0.5 text-muted">
                            Locked
                        </span>
                    @endif
                </div>

                <h1 class="text-2xl font-bold text-ink sm:text-3xl">{{ $material->title }}</h1>
                <p class="text-base leading-relaxed text-muted">{{ $material->description }}</p>
            </div>

            <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                <h2 class="text-sm font-bold text-ink">Learning objectives</h2>
                <ul class="mt-3 flex flex-col gap-2 text-sm text-muted">
                    @foreach ($material->learning_objectives ?? [] as $objective)
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1.5 h-1.5 w-1.5 rounded-full bg-brand shrink-0"></span>
                            <span>{{ $objective }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 pt-5">
                <div class="text-sm text-muted">
                    <span>{{ $contentStepsCount }} {{ Str::plural('content step', $contentStepsCount) }}</span>
                    <span> • </span>
                    <span>{{ $quizStepsCount }} review {{ Str::plural('question', $quizStepsCount) }}</span>
                    <span> • </span>
                    <span class="font-medium text-ink">{{ $completedStepsCount }}/{{ $totalStepsCount }} done</span>
                </div>

                @if (! auth()->check() && $resumeStep)
                    <a
                        href="{{ route('steps.show', [$course, $material, $resumeStep]) }}"
                        wire:navigate
                        class="inline-flex items-center justify-center rounded-xl bg-brand px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-hover transition-colors"
                    >
                        Log in to start material
                    </a>
                @elseif ($isUnlocked && $resumeStep)
                    <a
                        href="{{ route('steps.show', [$course, $material, $resumeStep]) }}"
                        wire:navigate
                        class="inline-flex items-center justify-center rounded-xl bg-brand px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-hover transition-colors"
                    >
                        {{ $isCompleted ? 'Review material' : ($completedStepsCount > 0 ? 'Continue material' : 'Start material') }}
                    </a>
                @else
                    <a
                        href="{{ route('courses.show', $course) }}"
                        wire:navigate
                        class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-surface px-4 py-2.5 text-sm font-semibold text-ink hover:bg-slate-50 transition-colors"
                    >
                        Complete previous material first
                    </a>
                @endif
            </div>
        </article>
    </div>
</x-layouts.app>
