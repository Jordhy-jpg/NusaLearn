@props([
    'title' => 'Lesson',
    'course',
    'material',
    'steps',
    'currentStep',
    'completedStepIds' => [],
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title }} — NusaLearn</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="min-h-screen bg-canvas text-ink antialiased flex flex-col">
        <header class="sticky top-0 z-20 border-b border-slate-200 bg-surface">
            <div class="mx-auto flex max-w-3xl flex-col gap-3 px-4 py-3.5 sm:px-6">
                <div class="flex items-center justify-between gap-4">
                    <a
                        href="{{ route('courses.show', $course) }}"
                        wire:navigate
                        class="inline-flex items-center gap-1.5 text-sm font-medium text-muted hover:text-ink"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                        <span>{{ $course->title }}</span>
                    </a>

                    <span class="text-sm font-semibold text-ink truncate">
                        {{ $material->title }}
                    </span>

                    <a
                        href="{{ route('materials.show', [$course, $material]) }}"
                        wire:navigate
                        class="text-xs font-medium text-muted hover:text-ink"
                    >
                        Overview
                    </a>
                </div>

                <div class="flex items-center gap-1.5" aria-label="Step progress">
                    @foreach ($steps as $item)
                        @php
                            $isCurrent = $item->id === $currentStep->id;
                            $isDone = in_array($item->id, $completedStepIds, true);
                        @endphp
                        <div
                            @class([
                                'h-2 flex-1 rounded-full transition-colors',
                                'bg-brand' => $isCurrent,
                                'bg-emerald-500' => ! $isCurrent && $isDone,
                                'bg-slate-200' => ! $isCurrent && ! $isDone,
                            ])
                            title="{{ $item->title }}"
                        ></div>
                    @endforeach
                </div>
            </div>
        </header>

        <main class="flex-1 py-8">
            <div class="mx-auto max-w-2xl px-4 sm:px-6">
                @if (session('status'))
                    <div class="mb-5 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-medium text-amber-900">
                        {{ session('status') }}
                    </div>
                @endif

                {{ $slot }}
            </div>
        </main>
        @livewireScripts
    </body>
</html>
