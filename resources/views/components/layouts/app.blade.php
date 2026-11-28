@props(['title' => 'NusaLearn'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title }}</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-canvas text-ink antialiased flex flex-col">
        <header class="sticky top-0 z-20 border-b border-slate-200 bg-surface/95 backdrop-blur-xs">
            <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3.5 sm:px-6">
                <div class="flex items-center gap-6">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-lg font-bold tracking-tight text-ink">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-brand text-sm font-bold text-white">N</span>
                        <span>NusaLearn</span>
                    </a>

                    <nav class="flex items-center gap-1 sm:gap-2">
                        <a
                            href="{{ route('dashboard') }}"
                            @class([
                                'rounded-lg px-3 py-1.5 text-sm font-medium transition-colors',
                                'bg-brand-soft text-brand' => request()->routeIs('dashboard'),
                                'text-muted hover:bg-slate-100 hover:text-ink' => ! request()->routeIs('dashboard'),
                            ])
                        >
                            Dashboard
                        </a>
                        <a
                            href="{{ route('catalog.index') }}"
                            @class([
                                'rounded-lg px-3 py-1.5 text-sm font-medium transition-colors',
                                'bg-brand-soft text-brand' => request()->routeIs('catalog.*', 'courses.*', 'materials.*'),
                                'text-muted hover:bg-slate-100 hover:text-ink' => ! request()->routeIs('catalog.*', 'courses.*', 'materials.*'),
                            ])
                        >
                            Catalog
                        </a>
                    </nav>
                </div>

                <div class="flex items-center gap-3">
                    <span class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-medium text-muted">
                        Demo Mode
                    </span>
                </div>
            </div>
        </header>

        <main class="flex-1">
            <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
                @if (session('status'))
                    <div class="mb-6 rounded-xl border border-teal-200 bg-teal-50 px-4 py-3 text-sm font-medium text-teal-900">
                        {{ session('status') }}
                    </div>
                @endif

                {{ $slot }}
            </div>
        </main>

        <footer class="border-t border-slate-200 bg-surface">
            <div class="mx-auto flex max-w-6xl flex-col gap-2 px-4 py-5 text-xs text-muted sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <span>NusaLearn — Interactive K-12 learning platform aligned with SDG 4 (Quality Education).</span>
                <span>Prototype preview (globally accessible demo mode)</span>
            </div>
        </footer>
    </body>
</html>
