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
                        wire:navigate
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

            <livewire:quiz-submission :course="$course" :material="$material" :step="$step" :previous-step="$previousStep" :next-step="$nextStep" :is-completed="$isCompleted" />
        @endif
    </article>
</x-layouts.player>
