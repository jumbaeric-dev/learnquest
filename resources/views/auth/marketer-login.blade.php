<x-parent-portal.auth-card title="Marketer sign in" subtitle="Open your referral dashboard.">
    <form method="POST" action="{{ route('marketer.login.submit') }}" class="space-y-5">
        @csrf
        <x-parent-portal.field name="email" label="Email" type="email" autocomplete="email" required autofocus />
        <x-parent-portal.field name="password" label="Password" type="password" autocomplete="current-password" required />
        <label class="flex items-center gap-2 text-sm text-slate-300">
            <input type="checkbox" name="remember" value="1" class="rounded border-slate-500">
            Remember me
        </label>
        <button type="submit" class="w-full rounded-2xl bg-gradient-to-r from-cyan-500 to-purple-600 px-6 py-4 font-extrabold text-white">
            Sign in
        </button>
    </form>
    <p class="mt-6 text-center text-sm text-slate-400">
        Need a marketer account?
        <a href="{{ route('marketer.register') }}" class="font-semibold text-cyan-400">Apply here</a>
    </p>
</x-parent-portal.auth-card>
