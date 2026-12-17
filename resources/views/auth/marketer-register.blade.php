<x-parent-portal.auth-card title="Become a LearnQuest partner" subtitle="Apply to share LearnQuest and earn referral commissions.">
    <form method="POST" action="{{ route('marketer.register.submit') }}" class="space-y-5">
        @csrf
        <x-parent-portal.field name="name" label="Your name" autocomplete="name" required autofocus />
        <x-parent-portal.field name="email" label="Email" type="email" autocomplete="email" required />
        <x-parent-portal.field name="password" label="Password (min. 8 characters)" type="password" autocomplete="new-password" required />
        <x-parent-portal.field name="password_confirmation" label="Confirm password" type="password" autocomplete="new-password" required />
        <button type="submit" class="w-full rounded-2xl bg-gradient-to-r from-cyan-500 to-purple-600 px-6 py-4 font-extrabold text-white">
            Apply to become a marketer
        </button>
    </form>
    <p class="mt-6 text-center text-sm text-slate-400">
        Already a marketer?
        <a href="{{ route('marketer.login') }}" class="font-semibold text-cyan-400">Sign in</a>
    </p>
</x-parent-portal.auth-card>
