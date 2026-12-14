<x-layouts.app title="Learning Catalog — NusaLearn">
    <div class="flex flex-col gap-8">
        <div>
            <h1 class="text-2xl font-bold text-ink sm:text-3xl">Learning Catalog</h1>
            <p class="mt-1 text-sm text-muted">Choose a course and work through its learning materials step by step.</p>
        </div>

        <form action="{{ route('catalog.index') }}" method="GET" class="grid grid-cols-1 gap-3 rounded-2xl border border-slate-200 bg-surface p-4 sm:grid-cols-4">
            <div class="sm:col-span-2">
                <label for="q" class="sr-only">Search courses</label>
                <input
                    id="q"
                    name="q"
                    type="search"
                    value="{{ $search }}"
                    placeholder="Search courses by title or topic..."
                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-ink placeholder:text-slate-400 focus:border-brand focus:outline-none"
                >
            </div>

            <div>
                <label for="subject" class="sr-only">Subject</label>
                <select
                    id="subject"
                    name="subject"
                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-ink focus:border-brand focus:outline-none"
                >
                    <option value="">All subjects</option>
                    @foreach ($subjects as $subjectOption)
                        <option value="{{ $subjectOption->value }}" @selected($selectedSubject === $subjectOption->value)>
                            {{ $subjectOption->label() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2">
                <select
                    id="level"
                    name="level"
                    aria-label="Level"
                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-ink focus:border-brand focus:outline-none"
                >
                    <option value="">All levels</option>
                    @foreach ($levels as $levelOption)
                        <option value="{{ $levelOption->value }}" @selected($selectedLevel === $levelOption->value)>
                            {{ $levelOption->label() }}
                        </option>
                    @endforeach
                </select>

                <button
                    type="submit"
                    class="shrink-0 rounded-xl bg-brand px-4 py-2 text-sm font-semibold text-white hover:bg-brand-hover transition-colors cursor-pointer"
                >
                    Filter
                </button>
            </div>
        </form>

        @if ($search !== '' || $selectedSubject || $selectedLevel)
            <div class="flex items-center justify-between text-sm text-muted">
                <span>Showing {{ $courses->count() }} matching {{ Str::plural('course', $courses->count()) }}</span>
                <a href="{{ route('catalog.index') }}" wire:navigate class="font-medium text-brand hover:text-brand-hover">
                    Clear filters
                </a>
            </div>
        @endif

        @if ($courses->isEmpty())
            <div class="rounded-2xl border border-dashed border-slate-300 bg-surface p-8 text-center">
                <h2 class="text-base font-semibold text-ink">No courses matched your filters</h2>
                <p class="mt-1 text-sm text-muted">Try clearing your search or choosing a different subject.</p>
                <a
                    href="{{ route('catalog.index') }}"
                    wire:navigate
                    class="mt-4 inline-flex items-center justify-center rounded-xl bg-brand px-4 py-2 text-sm font-semibold text-white hover:bg-brand-hover transition-colors"
                >
                    Show all courses
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($courses as $item)
                    @php
                        $course = $item['course'];
                        $summary = $item['summary'];
                    @endphp
                    <article class="flex flex-col justify-between gap-5 rounded-2xl border border-slate-200 bg-surface p-6">
                        <div class="flex flex-col gap-3">
                            <div class="flex flex-wrap items-center justify-between gap-2 text-xs font-medium">
                                <div class="flex items-center gap-2">
                                    <span class="rounded-full bg-brand-soft px-2.5 py-0.5 text-brand">
                                        {{ $course->subject->label() }}
                                    </span>
                                    <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-muted">
                                        {{ $course->level->label() }}
                                    </span>
                                </div>

                                @if ($summary['is_completed'])
                                    <span class="rounded-full bg-amber-100 px-2.5 py-0.5 font-semibold text-amber-accent">
                                        Completed
                                    </span>
                                @endif
                            </div>

                            <h2 class="text-lg font-bold text-ink">{{ $course->title }}</h2>
                            <p class="text-sm leading-relaxed text-muted">{{ $course->description }}</p>
                        </div>

                        <div class="flex flex-col gap-3 pt-3 border-t border-slate-100">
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
                                class="inline-flex items-center justify-center rounded-xl bg-brand px-4 py-2 text-sm font-semibold text-white hover:bg-brand-hover transition-colors"
                            >
                                {{ $summary['is_completed'] ? 'Review course' : ($summary['is_enrolled'] ? 'Continue course' : 'Start course') }}
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</x-layouts.app>
