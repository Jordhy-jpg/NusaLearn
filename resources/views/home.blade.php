<x-layouts.app title="NusaLearn — Quality Education for Indonesian Students">
    <section class="rounded-2xl border border-slate-200 bg-surface p-8 sm:p-10">
        <div class="max-w-2xl flex flex-col gap-5">
            <h1 class="text-3xl font-bold tracking-tight text-ink sm:text-4xl">
                Step-by-step learning built for Indonesian students.
            </h1>

            <p class="text-base leading-relaxed text-muted sm:text-lg">
                NusaLearn turns core school subjects into short, structured lessons and interactive review questions—helping learners master one concept at a time, anywhere.
            </p>

            <div class="flex flex-wrap items-center gap-3 pt-1">
                <a
                    href="{{ route('catalog.index') }}"
                    wire:navigate
                    class="inline-flex items-center justify-center rounded-xl bg-brand px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-hover transition-colors"
                >
                    Open Catalog
                </a>

                <a
                    href="{{ route('dashboard') }}"
                    wire:navigate
                    class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-surface px-5 py-2.5 text-sm font-semibold text-ink hover:bg-slate-50 transition-colors"
                >
                    Go to Dashboard
                </a>

                @if ($continueTarget)
                    <a
                        href="{{ route('steps.show', [$continueTarget['course'], $continueTarget['material'], $continueTarget['step']]) }}"
                        wire:navigate
                        class="inline-flex items-center justify-center rounded-xl bg-brand-soft px-5 py-2.5 text-sm font-semibold text-brand hover:bg-teal-100 transition-colors"
                    >
                        Resume {{ $continueTarget['course']->title }}
                    </a>
                @endif
            </div>
        </div>
    </section>

    <section class="mt-10 flex flex-col gap-5">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-ink">Available courses</h2>
                <p class="text-sm text-muted">Pick a course to preview its learning materials and try the step player.</p>
            </div>
            <a href="{{ route('catalog.index') }}" wire:navigate class="text-sm font-semibold text-brand hover:text-brand-hover">
                View all
            </a>
        </div>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
            @foreach ($featuredCourses as $item)
                @php
                    $course = $item['course'];
                    $summary = $item['summary'];
                @endphp
                <article class="flex flex-col justify-between gap-5 rounded-2xl border border-slate-200 bg-surface p-6">
                    <div class="flex flex-col gap-3">
                        <div class="flex flex-wrap items-center gap-2 text-xs font-medium">
                            <span class="rounded-full bg-brand-soft px-2.5 py-0.5 text-brand">
                                {{ $course->subject->label() }}
                            </span>
                            <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-muted">
                                {{ $course->level->label() }}
                            </span>
                        </div>

                        <h3 class="text-lg font-bold text-ink">{{ $course->title }}</h3>
                        <p class="text-sm leading-relaxed text-muted">{{ $course->description }}</p>
                    </div>

                    <div class="flex flex-col gap-3 pt-2 border-t border-slate-100">
                        <div class="flex items-center justify-between text-xs text-muted">
                            <span>{{ $course->learning_materials_count }} materials • {{ $course->steps_count }} steps</span>
                            @if ($summary['is_enrolled'])
                                <span class="font-semibold text-brand">{{ $summary['percentage'] }}%</span>
                            @endif
                        </div>

                        @if ($summary['is_enrolled'])
                            <x-progress-bar :value="$summary['percentage']" size="sm" />
                        @endif

                        <a
                            href="{{ route('courses.show', $course) }}"
                            wire:navigate
                            class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800 transition-colors"
                        >
                            {{ $summary['is_enrolled'] ? 'Continue course' : 'View course' }}
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
</x-layouts.app>
