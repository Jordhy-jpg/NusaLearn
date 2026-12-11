<x-layouts.app title="Sign up — NusaLearn">
    <div class="mx-auto max-w-md rounded-2xl border border-slate-200 bg-surface p-6 shadow-sm sm:p-8">
        <h1 class="text-2xl font-bold text-ink">Create your account</h1>
        <p class="mt-1 text-sm text-muted">Save your progress and learn at your own pace.</p>

        <form action="{{ route('register.store') }}" method="POST" class="mt-6 space-y-5">
            @csrf
            <div>
                <label for="name" class="mb-1 block text-sm font-medium text-ink">Name</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-ink focus:border-brand focus:outline-hidden focus:ring-2 focus:ring-brand/20">
                @error('name') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="email" class="mb-1 block text-sm font-medium text-ink">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-ink focus:border-brand focus:outline-hidden focus:ring-2 focus:ring-brand/20">
                @error('email') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="mb-1 block text-sm font-medium text-ink">Password</label>
                <input id="password" name="password" type="password" required autocomplete="new-password" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-ink focus:border-brand focus:outline-hidden focus:ring-2 focus:ring-brand/20">
                @error('password') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="mb-1 block text-sm font-medium text-ink">Confirm password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-ink focus:border-brand focus:outline-hidden focus:ring-2 focus:ring-brand/20">
            </div>
            <button type="submit" class="w-full rounded-lg bg-brand px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-hover">Create account</button>
        </form>
        <p class="mt-5 text-center text-sm text-muted">Already have an account? <a href="{{ route('login') }}" wire:navigate class="font-semibold text-brand hover:underline">Log in</a></p>
    </div>
</x-layouts.app>
