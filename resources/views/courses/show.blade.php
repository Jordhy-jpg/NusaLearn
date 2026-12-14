<x-layouts.app :title="$course->title . ' — NusaLearn'">
    <div class="flex flex-col gap-8">
        <div class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-surface p-6 sm:p-8">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <a href="{{ route('catalog.index') }}" wire:navigate class="text-sm font-medium text-muted hover:text-ink">
                    Back to catalog
                </a>

                <div class="flex items-center gap-2 text-xs font-medium">
                    <span class="rounded-full bg-brand-soft px-2.5 py-0.5 text-brand">
                        {{ $course->subject->label() }}
                    </span>
                    <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-muted">
                        {{ $course->level->label() }}
                    </span>
                    @if ($summary['is_completed'])
                        <span class="rounded-full bg-amber-100 px-2.5 py-0.5 font-semibold text-amber-accent">
                            Completed
                        </span>
                    @endif
                </div>
            </div>

            <div>
                <h1 class="text-2xl font-bold text-ink sm:text-3xl">{{ $course->title }}</h1>
                <p class="mt-2 max-w-2xl text-base leading-relaxed text-muted">{{ $course->description }}</p>
            </div>

            <div class="flex flex-col gap-2 max-w-md">
                <div class="flex items-center justify-between text-xs font-medium text-muted">
                    <span>{{ $summary['completed_steps'] }} of {{ $summary['total_steps'] }} steps completed</span>
                    <span class="font-semibold text-ink">{{ $summary['percentage'] }}%</span>
                </div>
                <x-progress-bar :value="$summary['percentage']" />
            </div>

            <div class="flex flex-wrap items-center gap-3 pt-1">
                @if ($summary['next_material'] && $summary['next_step'])
                    <a
                        href="{{ route('steps.show', [$course, $summary['next_material'], $summary['next_step']]) }}"
                        wire:navigate
                        class="inline-flex items-center justify-center rounded-xl bg-brand px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-hover transition-colors"
                    >
                        {{ $summary['is_completed'] ? 'Review from start' : ($summary['is_enrolled'] ? 'Continue learning' : 'Start course') }}
                    </a>
                @endif

                @if ($summary['is_enrolled'])
                    <form action="{{ route('progress.reset') }}" method="POST">
                        @csrf
                        <input type="hidden" name="course" value="{{ $course->slug }}">
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-surface px-4 py-2.5 text-sm font-medium text-muted hover:bg-slate-50 hover:text-ink transition-colors cursor-pointer"
                        >
                            Reset course progress
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <section class="flex flex-col gap-4">
            <h2 class="text-xl font-bold text-ink">Learning path</h2>

            <div class="flex flex-col gap-4">
                @foreach ($materials as $item)
                    @php
                        $material = $item['material'];
                        $isUnlocked = $item['is_unlocked'];
                        $isCompleted = $item['is_completed'];
                    @endphp
                    <article
                        @class([
                            'flex flex-col gap-4 rounded-2xl border p-6 sm:flex-row sm:items-center sm:justify-between',
                            'border-emerald-200 bg-surface' => $isCompleted,
                            'border-teal-200 bg-surface' => $isUnlocked && ! $isCompleted,
                            'border-slate-200 bg-slate-50/75 opacity-80' => ! $isUnlocked,
                        ])
                    >
                        <div class="flex items-start gap-4">
                            <div
                                @class([
                                    'flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-sm font-bold',
                                    'bg-emerald-100 text-success' => $isCompleted,
                                    'bg-brand text-white' => $isUnlocked && ! $isCompleted,
                                    'bg-slate-200 text-muted' => ! $isUnlocked,
                                ])
                            >
                                {{ $material->order }}
                            </div>

                            <div class="flex flex-col gap-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-base font-bold text-ink">{{ $material->title }}</h3>
                                    @if ($isCompleted)
                                        <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-success">
                                            Completed
                                        </span>
                                    @elseif ($isUnlocked)
                                        <span class="rounded-full bg-brand-soft px-2.5 py-0.5 text-xs font-semibold text-brand">
                                            Up next
                                        </span>
                                    @else
                                        <span class="rounded-full bg-slate-200 px-2.5 py-0.5 text-xs font-medium text-muted">
                                            Locked
                                        </span>
                                    @endif
                                </div>

                                <p class="text-sm text-muted">{{ $material->description }}</p>
                                <p class="text-xs font-medium text-muted">
                                    {{ $item['completed_steps'] }} of {{ $item['total_steps'] }} steps completed
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <a
                                href="{{ route('materials.show', [$course, $material]) }}"
                                wire:navigate
                                class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-surface px-4 py-2 text-sm font-semibold text-ink hover:bg-slate-50 transition-colors"
                            >
                                Details
                            </a>

                            @if ($isUnlocked && $item['resume_step'])
                                <a
                                    href="{{ route('steps.show', [$course, $material, $item['resume_step']]) }}"
                                    wire:navigate
                                    class="inline-flex items-center justify-center rounded-xl bg-brand px-4 py-2 text-sm font-semibold text-white hover:bg-brand-hover transition-colors"
                                >
                                    {{ $isCompleted ? 'Review' : 'Open' }}
                                </a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    </div>
</x-layouts.app>
