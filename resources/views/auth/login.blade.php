<x-layouts.app title="Log in — NusaLearn">
    <div class="mx-auto max-w-md rounded-2xl border border-slate-200 bg-surface p-6 shadow-sm sm:p-8">
        <h1 class="text-2xl font-bold text-ink">Welcome back</h1>
        <p class="mt-1 text-sm text-muted">Log in to continue learning.</p>

        <form action="{{ route('login.store') }}" method="POST" class="mt-6 space-y-5">
            @csrf
            <div>
                <label for="email" class="mb-1 block text-sm font-medium text-ink">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-ink focus:border-brand focus:outline-hidden focus:ring-2 focus:ring-brand/20">
                @error('email') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="mb-1 block text-sm font-medium text-ink">Password</label>
                <input id="password" name="password" type="password" required autocomplete="current-password" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-ink focus:border-brand focus:outline-hidden focus:ring-2 focus:ring-brand/20">
                @error('password') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
            <label class="flex items-center gap-2 text-sm text-muted"><input type="checkbox" name="remember" value="1" @checked(old('remember')) class="rounded border-slate-300 text-brand focus:ring-brand"> Remember me</label>
            <button type="submit" class="w-full rounded-lg bg-brand px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-hover">Log in</button>
        </form>
        <p class="mt-5 text-center text-sm text-muted">New to NusaLearn? <a href="{{ route('register') }}" wire:navigate class="font-semibold text-brand hover:underline">Create an account</a></p>
    </div>
</x-layouts.app>
