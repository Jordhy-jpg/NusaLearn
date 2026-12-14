<div>
    @if ($errors->has('selectedOption'))
        <p class="mb-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-danger">Choose an answer before checking.</p>
    @endif

    @if ($result && ! $result['correct'])
        <p class="mb-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-danger">Not quite. Try another answer. (Attempt {{ $result['attempts'] }})</p>
    @endif

    @if ($result && $result['correct'])
        <div class="mb-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-950">
            <p class="font-semibold text-success">Correct!</p>
            @if ($result['explanation'])
                <p class="mt-1 leading-relaxed">{{ $result['explanation'] }}</p>
            @endif
        </div>
    @endif

    <form wire:submit="submit" class="flex flex-col gap-3">
        @foreach ($step->options ?? [] as $index => $option)
            <label wire:key="option-{{ $index }}" class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white p-4 text-sm font-medium text-ink transition-colors hover:border-brand hover:bg-slate-50">
                <input type="radio" wire:model="selectedOption" value="{{ $index }}" class="h-4 w-4 accent-brand">
                <span>{{ $option }}</span>
            </label>
        @endforeach

        <div class="mt-3 flex items-center justify-between gap-4 border-t border-slate-100 pt-5">
            @if ($previousStep)
                <a href="{{ route('steps.show', [$course, $material, $previousStep]) }}" wire:navigate class="text-sm font-medium text-muted hover:text-ink">Previous step</a>
            @else
                <span></span>
            @endif
            <div class="flex items-center gap-3">
                <button type="submit" wire:loading.attr="disabled" class="inline-flex items-center justify-center rounded-xl bg-brand px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-hover">Check answer</button>
                @if ($isCompleted)
                    <a href="{{ $nextStep ? route('steps.show', [$course, $material, $nextStep]) : route('materials.finish', [$course, $material]) }}" wire:navigate class="inline-flex items-center justify-center rounded-xl bg-brand px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-hover">{{ $nextStep ? 'Continue' : 'Finish material' }}</a>
                @endif
            </div>
        </div>
    </form>

    <noscript>
        <form action="{{ route('steps.complete', [$course, $material, $step]) }}" method="POST" class="mt-4">
            @csrf
            <label class="sr-only" for="fallback-selected-option">Answer</label>
            <select id="fallback-selected-option" name="selected_option" required class="rounded-lg border border-slate-300 p-2">
                <option value="">Choose an answer</option>
                @foreach ($step->options ?? [] as $index => $option)
                    <option value="{{ $index }}">{{ $option }}</option>
                @endforeach
            </select>
            <button class="rounded-xl bg-brand px-5 py-2.5 text-sm font-semibold text-white">Check answer</button>
        </form>
    </noscript>
</div>
