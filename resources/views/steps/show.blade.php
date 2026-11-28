<x-layouts.player
    :title="$step->title"
    :course="$course"
    :material="$material"
    :steps="$steps"
    :currentStep="$step"
    :completedStepIds="$completedStepIds"
>
    @php
        $quizResult = session('quiz_result');
    @endphp

    <article class="flex flex-col gap-6 rounded-2xl border border-slate-200 bg-surface p-6 sm:p-8">
        <div class="flex items-center justify-between gap-3">
            <span class="text-xs font-semibold text-brand">
                Step {{ $currentIndex }} of {{ $steps->count() }} • {{ $step->type->label() }}
            </span>

            @if ($isCompleted)
                <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-success">
                    Completed
                </span>
            @endif
        </div>

        <h1 class="text-2xl font-bold text-ink">{{ $step->title }}</h1>

        @if ($step->isContent())
            @if ($step->image_path)
                <img
                    src="{{ Storage::url($step->image_path) }}"
                    alt="{{ $step->title }}"
                    class="w-full rounded-xl border border-slate-200 object-cover"
                >
            @endif

            @if ($step->youtubeEmbedUrl())
                <div class="aspect-video w-full overflow-hidden rounded-xl border border-slate-200 bg-slate-900">
                    <iframe
                        src="{{ $step->youtubeEmbedUrl() }}"
                        title="{{ $step->title }}"
                        class="h-full w-full"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen
                    ></iframe>
                </div>
            @endif

            <div class="lesson-prose">
                {!! $step->renderedBody() !!}
            </div>

            <div class="flex items-center justify-between gap-4 border-t border-slate-100 pt-5">
                @if ($previousStep)
                    <a
                        href="{{ route('steps.show', [$course, $material, $previousStep]) }}"
                        class="text-sm font-medium text-muted hover:text-ink"
                    >
                        Previous step
                    </a>
                @else
                    <span></span>
                @endif

                <form action="{{ route('steps.complete', [$course, $material, $step]) }}" method="POST">
                    @csrf
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center rounded-xl bg-brand px-6 py-2.5 text-sm font-semibold text-white hover:bg-brand-hover transition-colors cursor-pointer"
                    >
                        {{ $nextStep ? 'Continue' : 'Complete material' }}
                    </button>
                </form>
            </div>
        @else
            <p class="text-base leading-relaxed text-ink">
                {{ $step->question_prompt }}
            </p>

            @if ($errors->has('selected_option'))
                <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-danger">
                    Please choose an answer before checking.
                </div>
            @endif

            @if (is_array($quizResult) && $quizResult['correct'] === false)
                <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-danger">
                    Not quite — try another answer. (Attempt {{ $quizResult['attempts'] }})
                </div>
            @endif

            @if (is_array($quizResult) && $quizResult['correct'] === true)
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-950">
                    <p class="font-semibold text-success">Correct!</p>
                    @if (! empty($quizResult['explanation']))
                        <p class="mt-1 leading-relaxed">{{ $quizResult['explanation'] }}</p>
                    @endif
                </div>
            @endif

            <form action="{{ route('steps.complete', [$course, $material, $step]) }}" method="POST" class="flex flex-col gap-3">
                @csrf

                @foreach ($step->options ?? [] as $index => $option)
                    @php
                        $isSelected = is_array($quizResult) && ($quizResult['selected_option'] ?? null) === $index;
                    @endphp
                    <label
                        @class([
                            'flex items-center gap-3 rounded-xl border p-4 text-sm font-medium cursor-pointer transition-colors',
                            'border-emerald-400 bg-emerald-50/70 text-ink' => is_array($quizResult) && $quizResult['correct'] && $isSelected,
                            'border-rose-300 bg-rose-50/70 text-ink' => is_array($quizResult) && ! $quizResult['correct'] && $isSelected,
                            'border-slate-200 bg-white hover:border-brand hover:bg-slate-50 text-ink' => ! $isSelected,
                        ])
                    >
                        <input
                            type="radio"
                            name="selected_option"
                            value="{{ $index }}"
                            @checked($isSelected)
                            class="h-4 w-4 accent-brand"
                            required
                        >
                        <span>{{ $option }}</span>
                    </label>
                @endforeach

                <div class="mt-3 flex items-center justify-between gap-4 border-t border-slate-100 pt-5">
                    @if ($previousStep)
                        <a
                            href="{{ route('steps.show', [$course, $material, $previousStep]) }}"
                            class="text-sm font-medium text-muted hover:text-ink"
                        >
                            Previous step
                        </a>
                    @else
                        <span></span>
                    @endif

                    <div class="flex items-center gap-3">
                        <button
                            type="submit"
                            @class([
                                'inline-flex items-center justify-center rounded-xl px-5 py-2.5 text-sm font-semibold transition-colors cursor-pointer',
                                'border border-slate-300 bg-surface text-ink hover:bg-slate-50' => $isCompleted,
                                'bg-brand text-white hover:bg-brand-hover' => ! $isCompleted,
                            ])
                        >
                            Check answer
                        </button>

                        @if ($isCompleted)
                            <a
                                href="{{ $nextStep ? route('steps.show', [$course, $material, $nextStep]) : route('materials.finish', [$course, $material]) }}"
                                class="inline-flex items-center justify-center rounded-xl bg-brand px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-hover transition-colors"
                            >
                                {{ $nextStep ? 'Continue' : 'Finish material' }}
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        @endif
    </article>
</x-layouts.player>
