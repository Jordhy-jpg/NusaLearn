<x-layouts.app title="Admin Dashboard | NusaLearn">
    <div class="flex flex-col gap-6">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-brand">Administration</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight">Platform overview</h1>
        </div>

        <dl class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($counts as $label => $count)
                <div class="rounded-2xl border border-slate-200 bg-surface p-5">
                    <dt class="text-sm font-medium capitalize text-muted">{{ $label }}</dt>
                    <dd class="mt-2 text-3xl font-bold">{{ number_format($count) }}</dd>
                </div>
            @endforeach
        </dl>

        <section class="rounded-2xl border border-slate-200 bg-surface p-6">
            <h2 class="text-lg font-semibold">Course authoring</h2>
            <p class="mt-2 text-sm text-muted">Manage courses, learning materials, and lesson steps from the administration panel.</p>
            <p class="mt-4 text-sm font-medium text-muted">Authoring tools are being added.</p>
        </section>
    </div>
</x-layouts.app>
