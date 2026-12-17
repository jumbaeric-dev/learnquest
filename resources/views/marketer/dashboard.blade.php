<x-marketer.layout>
    <section class="rounded-3xl border border-white/10 bg-gradient-to-br from-indigo-950 to-slate-900 p-6 sm:p-8">
        <p class="text-sm font-bold uppercase tracking-widest text-cyan-300">Marketer dashboard</p>
        <h1 class="mt-2 text-3xl font-extrabold">{{ auth()->user()->name }}</h1>
        @if ($marketer->status === \App\Models\Marketer::STATUS_PENDING)
            <p class="mt-3 text-amber-200">Your application is awaiting admin approval. Your referral link will activate once approved.</p>
        @elseif ($marketer->status === \App\Models\Marketer::STATUS_SUSPENDED)
            <p class="mt-3 text-rose-200">Your referral access is suspended. Contact LearnQuest support if you think this is a mistake.</p>
        @else
            <p class="mt-3 text-slate-300">
                @if ($settings->is_active)
                    @if ($settings->commission_mode === 'fixed')
                        Earn {{ \App\Support\Money::format($settings->fixed_amount_minor, $settings->fixed_currency) }} for each eligible first payment.
                    @else
                        Earn {{ number_format($settings->percentage_basis_points / 100, 2) }}% of each eligible first payment.
                    @endif
                @else
                    The referral program is temporarily inactive. Your account and analytics remain available.
                @endif
            </p>
            @if ($referralUrl)
                <div class="mt-5 space-y-3">
                    <label for="referral-link" class="block text-sm font-bold text-slate-200">Your referral link</label>
                    <div class="flex flex-col gap-2 sm:flex-row">
                        <input id="referral-link" readonly value="{{ $referralUrl }}" class="min-w-0 flex-1 rounded-xl border border-white/15 bg-slate-950 px-3 py-3 text-sm text-white">
                        <button type="button" class="rounded-xl bg-cyan-500 px-4 py-3 font-bold text-slate-950" onclick="navigator.clipboard.writeText(document.getElementById('referral-link').value)">
                            Copy link
                        </button>
                        <a class="rounded-xl border border-white/20 px-4 py-3 text-center font-bold hover:bg-white/10" target="_blank" rel="noopener noreferrer" href="https://wa.me/?text={{ rawurlencode('Join LearnQuest: ' . $referralUrl) }}">
                            Share on WhatsApp
                        </a>
                    </div>
                    <p class="text-xs text-slate-400">Referrals are attributed to the latest link clicked for 30 days.</p>
                </div>
            @endif
        @endif
    </section>

    <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([
            ['Link clicks', number_format($clicks)],
            ['Registrations', number_format($registrations)],
            ['First paid conversions', number_format($conversions)],
            ['Account status', ucfirst($marketer->status)],
        ] as [$label, $value])
            <article class="rounded-2xl border border-white/10 bg-slate-900 p-5">
                <p class="text-sm text-slate-400">{{ $label }}</p>
                <p class="mt-2 text-2xl font-extrabold text-white">{{ $value }}</p>
            </article>
        @endforeach
    </section>

    <section class="grid gap-4 lg:grid-cols-2">
        <article class="rounded-2xl border border-white/10 bg-slate-900 p-5">
            <h2 class="text-xl font-extrabold">Payable earnings</h2>
            <p class="mt-1 text-sm text-slate-400">Commissions waiting for manual payout.</p>
            <ul class="mt-4 space-y-2">
                @forelse ($payableEarnings as $amount)
                    <li class="text-2xl font-bold text-cyan-300">{{ $amount }}</li>
                @empty
                    <li class="text-slate-400">No payable commissions yet.</li>
                @endforelse
            </ul>
        </article>
        <article class="rounded-2xl border border-white/10 bg-slate-900 p-5">
            <h2 class="text-xl font-extrabold">Paid earnings</h2>
            <p class="mt-1 text-sm text-slate-400">Payouts recorded by LearnQuest.</p>
            <ul class="mt-4 space-y-2">
                @forelse ($paidEarnings as $amount)
                    <li class="text-2xl font-bold text-emerald-300">{{ $amount }}</li>
                @empty
                    <li class="text-slate-400">No payouts recorded yet.</li>
                @endforelse
            </ul>
        </article>
    </section>

    <section class="grid gap-6 lg:grid-cols-2">
        <article class="rounded-2xl border border-white/10 bg-slate-900 p-5">
            <h2 class="text-xl font-extrabold">Recent referrals</h2>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-slate-400"><tr><th class="py-2">Name</th><th>Registered</th><th>Status</th></tr></thead>
                    <tbody class="divide-y divide-white/10">
                        @forelse ($recentReferrals as $referral)
                            <tr>
                                <td class="py-3 font-semibold">Referral #{{ $referral->id }}</td>
                                <td>{{ $referral->created_at->format('M j, Y') }}</td>
                                <td>{{ $referral->referral_converted_at ? 'First payment' : 'Registered' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="py-4 text-slate-400">No referred families yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>

        <article class="rounded-2xl border border-white/10 bg-slate-900 p-5">
            <h2 class="text-xl font-extrabold">Recent commissions</h2>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-slate-400"><tr><th class="py-2">Earned</th><th>Date</th><th>Status</th></tr></thead>
                    <tbody class="divide-y divide-white/10">
                        @forelse ($commissions as $commission)
                            <tr>
                                <td class="py-3 font-semibold">{{ $commission->formattedAmount() }}</td>
                                <td>{{ $commission->created_at->format('M j, Y') }}</td>
                                <td>{{ ucfirst($commission->status) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="py-4 text-slate-400">No commissions yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>
    </section>
</x-marketer.layout>
