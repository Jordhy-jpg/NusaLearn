<x-layouts.app title="Your profile — NusaLearn">
    <div class="mx-auto max-w-2xl rounded-2xl border border-slate-200 bg-surface p-6 shadow-sm sm:p-8">
        <h1 class="text-2xl font-bold text-ink">Your profile</h1>
        <p class="mt-1 text-sm text-muted">Manage your name, email, and password.</p>

        <form action="{{ route('profile.update') }}" method="POST" class="mt-6 space-y-5">
            @csrf
            @method('PATCH')
            <div>
                <label for="name" class="mb-1 block text-sm font-medium text-ink">Name</label>
                <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autocomplete="name" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-ink focus:border-brand focus:outline-hidden focus:ring-2 focus:ring-brand/20">
                @error('name') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="email" class="mb-1 block text-sm font-medium text-ink">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="email" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-ink focus:border-brand focus:outline-hidden focus:ring-2 focus:ring-brand/20">
                @error('email') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
            <div class="border-t border-slate-200 pt-5">
                <h2 class="font-semibold text-ink">Change password</h2>
                <p class="mt-1 text-sm text-muted">Leave these fields blank to keep your current password.</p>
            </div>
            <div>
                <label for="current_password" class="mb-1 block text-sm font-medium text-ink">Current password</label>
                <input id="current_password" name="current_password" type="password" autocomplete="current-password" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-ink focus:border-brand focus:outline-hidden focus:ring-2 focus:ring-brand/20">
                @error('current_password') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="mb-1 block text-sm font-medium text-ink">New password</label>
                <input id="password" name="password" type="password" autocomplete="new-password" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-ink focus:border-brand focus:outline-hidden focus:ring-2 focus:ring-brand/20">
                @error('password') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="mb-1 block text-sm font-medium text-ink">Confirm new password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-ink focus:border-brand focus:outline-hidden focus:ring-2 focus:ring-brand/20">
            </div>
            <button type="submit" class="rounded-lg bg-brand px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-hover">Save changes</button>
        </form>
    </div>
</x-layouts.app>
