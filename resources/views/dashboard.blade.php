<x-layouts.app title="Dashboard — NusaLearn">
    <div class="flex flex-col gap-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-ink sm:text-3xl">Welcome back, {{ $learner->name }}</h1>
                <p class="mt-1 text-sm text-muted">Track your progress across courses and pick up right where you left off.</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a
                    href="{{ route('catalog.index') }}"
                    wire:navigate
                    class="inline-flex items-center justify-center rounded-xl bg-brand px-4 py-2 text-sm font-semibold text-white hover:bg-brand-hover transition-colors"
                >
                    Browse catalog
                </a>

                @if ($stats['enrolled_courses'] > 0)
                    <form action="{{ route('progress.reset') }}" method="POST">
                        @csrf
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-surface px-4 py-2 text-sm font-medium text-muted hover:bg-slate-50 hover:text-ink transition-colors cursor-pointer"
                        >
                            Reset all progress
                        </button>
                    </form>
                @endif
            </div>
        </div>

        @if ($continueTarget)
            <section class="rounded-2xl border border-teal-200 bg-surface p-6 sm:p-7">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex flex-col gap-2">
                        <span class="text-xs font-semibold text-brand">Continue learning</span>
                        <h2 class="text-xl font-bold text-ink">{{ $continueTarget['course']->title }}</h2>
                        <p class="text-sm text-muted">
                            Next up: <span class="font-medium text-ink">{{ $continueTarget['material']->title }}</span> — {{ $continueTarget['step']->title }}
                        </p>
                        <div class="mt-1 flex items-center gap-3 max-w-sm">
                            <x-progress-bar :value="$continueTarget['summary']['percentage']" size="sm" />
                            <span class="text-xs font-semibold text-ink shrink-0">{{ $continueTarget['summary']['percentage'] }}%</span>
                        </div>
                    </div>

                    <a
                        href="{{ route('steps.show', [$continueTarget['course'], $continueTarget['material'], $continueTarget['step']]) }}"
                        wire:navigate
                        class="inline-flex items-center justify-center rounded-xl bg-brand px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-hover transition-colors shrink-0"
                    >
                        Resume lesson
                    </a>
                </div>
            </section>
        @endif

        <section class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-surface p-5">
                <p class="text-sm text-muted">Courses started</p>
                <p class="mt-1 text-2xl font-bold text-ink">{{ $stats['enrolled_courses'] }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-surface p-5">
                <p class="text-sm text-muted">Materials completed</p>
                <p class="mt-1 text-2xl font-bold text-ink">{{ $stats['completed_materials'] }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-surface p-5">
                <p class="text-sm text-muted">Courses completed</p>
                <p class="mt-1 text-2xl font-bold text-ink">{{ $stats['completed_courses'] }}</p>
            </div>
        </section>

        <section class="flex flex-col gap-4">
            <h2 class="text-lg font-bold text-ink">Your courses</h2>

            @if ($enrolledCourses->isEmpty())
                <div class="rounded-2xl border border-dashed border-slate-300 bg-surface p-8 text-center">
                    <h3 class="text-base font-semibold text-ink">You have not started a course yet</h3>
                    <p class="mt-1 text-sm text-muted">Open the learning catalog and start your first lesson to see your progress here.</p>
                    <a
                        href="{{ route('catalog.index') }}"
                        wire:navigate
                        class="mt-4 inline-flex items-center justify-center rounded-xl bg-brand px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-hover transition-colors"
                    >
                        Explore learning catalog
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($enrolledCourses as $item)
                        @php
                            $course = $item['course'];
                            $summary = $item['summary'];
                        @endphp
                        <article class="flex flex-col justify-between gap-4 rounded-2xl border border-slate-200 bg-surface p-6">
                            <div class="flex flex-col gap-2.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="rounded-full bg-brand-soft px-2.5 py-0.5 text-xs font-medium text-brand">
                                        {{ $course->subject->label() }}
                                    </span>

                                    @if ($summary['is_completed'])
                                        <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-accent">
                                            Completed
                                        </span>
                                    @endif
                                </div>

                                <h3 class="text-lg font-bold text-ink">{{ $course->title }}</h3>
                                <p class="text-sm text-muted">
                                    {{ $summary['completed_materials'] }} of {{ $summary['total_materials'] }} materials • {{ $summary['completed_steps'] }} of {{ $summary['total_steps'] }} steps
                                </p>
                            </div>

                            <div class="flex flex-col gap-3">
                                <div class="flex items-center gap-3">
                                    <x-progress-bar :value="$summary['percentage']" size="sm" />
                                    <span class="text-xs font-semibold text-ink shrink-0">{{ $summary['percentage'] }}%</span>
                                </div>

                                <a
                                    href="{{ route('courses.show', $course) }}"
                                    wire:navigate
                                    class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-surface px-4 py-2 text-sm font-semibold text-ink hover:bg-slate-50 transition-colors"
                                >
                                    {{ $summary['is_completed'] ? 'Review course' : 'Continue course' }}
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-layouts.app>
