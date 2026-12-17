<x-child.layout.guest-layout title="Referral program">
    <main class="mx-auto max-w-7xl space-y-8 px-4 py-8 text-slate-100">
        <div>
            <a href="{{ url('/admin') }}" class="text-sm font-semibold text-cyan-300">← Admin panel</a>
            <h1 class="mt-3 text-3xl font-extrabold">Referral program</h1>
            <p class="mt-1 text-slate-400">Review marketers, set the global commission, and record manual payouts.</p>
        </div>

        @if (session('status'))
            <p role="status" class="rounded-xl border border-emerald-400/30 bg-emerald-400/10 px-4 py-3">{{ session('status') }}</p>
        @endif

        <section class="rounded-2xl border border-white/10 bg-slate-900 p-5 sm:p-7">
            <h2 class="text-xl font-extrabold">Commission settings</h2>
            <p class="mt-1 text-sm text-slate-400">One global rate applies to every eligible first successful payment. The program starts disabled until configured.</p>
            <form method="POST" action="{{ route('admin.referrals.settings') }}" class="mt-5 grid gap-4 sm:grid-cols-2">
                @csrf
                @method('PUT')
                <label class="flex items-center gap-3 sm:col-span-2">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $settings->is_active)) class="rounded border-slate-500">
                    <span class="font-semibold">Referral program active</span>
                </label>
                <label class="space-y-1">
                    <span class="block text-sm font-semibold">Commission type</span>
                    <select name="commission_mode" class="w-full rounded-xl border border-white/15 bg-slate-950 px-3 py-3">
                        <option value="percentage" @selected(old('commission_mode', $settings->commission_mode) === 'percentage')>Percentage of first payment</option>
                        <option value="fixed" @selected(old('commission_mode', $settings->commission_mode) === 'fixed')>Fixed amount</option>
                    </select>
                </label>
                <label class="space-y-1">
                    <span class="block text-sm font-semibold">Percentage (0–100)</span>
                    <input name="percentage" inputmode="decimal" value="{{ old('percentage', number_format($settings->percentage_basis_points / 100, 2, '.', '')) }}" placeholder="10.00" class="w-full rounded-xl border border-white/15 bg-slate-950 px-3 py-3">
                </label>
                <label class="space-y-1">
                    <span class="block text-sm font-semibold">Fixed amount</span>
                    <input name="fixed_amount" inputmode="decimal" value="{{ old('fixed_amount', number_format($settings->fixed_amount_minor / 100, 2, '.', '')) }}" placeholder="500.00" class="w-full rounded-xl border border-white/15 bg-slate-950 px-3 py-3">
                </label>
                <label class="space-y-1">
                    <span class="block text-sm font-semibold">Fixed amount currency</span>
                    <select name="fixed_currency" class="w-full rounded-xl border border-white/15 bg-slate-950 px-3 py-3">
                        @foreach (config('learnquest.billing.currencies', ['KES']) as $currency)
                            <option value="{{ $currency }}" @selected(old('fixed_currency', $settings->fixed_currency) === $currency)>{{ $currency }}</option>
                        @endforeach
                    </select>
                </label>
                @if ($errors->any())
                    <ul class="space-y-1 text-sm text-rose-300 sm:col-span-2">
                        @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                @endif
                <button class="rounded-xl bg-cyan-500 px-5 py-3 font-extrabold text-slate-950 sm:col-span-2 sm:justify-self-start">Save commission settings</button>
            </form>
        </section>

        <section class="rounded-2xl border border-white/10 bg-slate-900 p-5 sm:p-7">
            <h2 class="text-xl font-extrabold">Marketer applications</h2>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-sm">
                    <thead class="text-slate-400"><tr><th class="py-3">Marketer</th><th>Joined</th><th>Status</th><th>Actions</th></tr></thead>
                    <tbody class="divide-y divide-white/10">
                        @forelse ($marketers as $marketer)
                            <tr>
                                <td class="py-3"><strong>{{ $marketer->user->name }}</strong><br><span class="text-slate-400">{{ $marketer->user->email }}</span></td>
                                <td>{{ $marketer->created_at->format('M j, Y') }}</td>
                                <td>{{ ucfirst($marketer->status) }}</td>
                                <td class="flex gap-2 py-3">
                                    @if ($marketer->status !== \App\Models\Marketer::STATUS_APPROVED)
                                        <form method="POST" action="{{ route('admin.referrals.marketers.approve', $marketer) }}">@csrf<button class="rounded-lg bg-emerald-600 px-3 py-2 font-bold">Approve</button></form>
                                    @endif
                                    @if ($marketer->status !== \App\Models\Marketer::STATUS_SUSPENDED)
                                        <form method="POST" action="{{ route('admin.referrals.marketers.suspend', $marketer) }}">@csrf<button class="rounded-lg bg-rose-700 px-3 py-2 font-bold">Suspend</button></form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-4 text-slate-400">No marketer accounts.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $marketers->links() }}
        </section>

        <section class="rounded-2xl border border-white/10 bg-slate-900 p-5 sm:p-7">
            <h2 class="text-xl font-extrabold">Commission ledger</h2>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead class="text-slate-400"><tr><th class="py-3">Marketer</th><th>Referred family</th><th>Commission</th><th>Status</th><th>Payout</th></tr></thead>
                    <tbody class="divide-y divide-white/10">
                        @forelse ($commissions as $commission)
                            <tr>
                                <td class="py-3">{{ $commission->marketer->user->name }}</td>
                                <td>{{ $commission->referredUser?->name ?? 'Account removed' }}</td>
                                <td>{{ $commission->formattedAmount() }}</td>
                                <td>{{ ucfirst($commission->status) }}@if($commission->paid_at)<br><span class="text-slate-400">{{ $commission->paid_at->format('M j, Y') }}</span>@endif</td>
                                <td>
                                    @if ($commission->status === \App\Models\ReferralCommission::STATUS_PENDING)
                                        <form method="POST" action="{{ route('admin.referrals.commissions.paid', $commission) }}" class="flex items-center gap-2">
                                            @csrf
                                            <input name="payout_reference" maxlength="120" placeholder="Reference (optional)" class="w-44 rounded-lg border border-white/15 bg-slate-950 px-2 py-2">
                                            <button class="rounded-lg bg-emerald-600 px-3 py-2 font-bold">Record paid</button>
                                        </form>
                                    @else
                                        <span class="text-slate-400">{{ $commission->payout_reference ?: 'Recorded' }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-4 text-slate-400">No commissions have been earned.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $commissions->links() }}
        </section>
    </main>
</x-child.layout.guest-layout>
