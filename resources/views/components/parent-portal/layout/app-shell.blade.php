@props([
'active' => 'overview',
])

<div
    data-parent-portal
    class="parent-portal min-h-screen w-full max-w-full overflow-x-clip"
    x-data="{ mobileMenuOpen: false }"
    @keydown.escape.window="mobileMenuOpen = false"
>
    <header class="parent-portal__header border-b border-white/10 backdrop-blur">
        <div class="parent-portal__header-inner mx-auto flex w-full max-w-6xl items-center justify-between gap-2 px-4 py-3">

            <a
                href="{{ route('parent.dashboard') }}"
                class="flex shrink-0 items-center gap-2 font-extrabold">
                <span class="text-2xl">🚀</span>

                <span class="parent-portal__brand-name bg-gradient-to-r from-cyan-400 to-purple-400 bg-clip-text text-transparent">
                    LearnQuest
                </span>

                <span class="parent-portal__eyebrow hidden text-xs font-semibold uppercase tracking-wider sm:inline">
                    {{ __('localization.parent') }}
                </span>
            </a>

            <nav class="parent-portal__desktop-nav hidden items-center gap-1 md:flex" aria-label="{{ __('localization.parent_navigation') }}">
                <a
                    href="{{ route('parent.dashboard') }}"
                    @class([ 'parent-portal__nav-link relative z-10 rounded-xl px-3 py-2 text-sm font-semibold transition' , 'bg-white/15 text-white'=> $active === 'overview',
                    'text-slate-300 hover:bg-white/5 hover:text-white' => $active !== 'overview',
                    ])
                    @if($active === 'overview') aria-current="page" @endif
                    >
                    {{ __('localization.overview') }}
                </a>
                <a
                    href="{{ route('parent.children.index') }}"
                    @class([ 'parent-portal__nav-link relative z-10 rounded-xl px-3 py-2 text-sm font-semibold transition' , 'bg-white/15 text-white'=> $active === 'children', 'text-slate-300 hover:bg-white/5 hover:text-white' => $active !== 'children' ])
                    @if($active === 'children') aria-current="page" @endif
                    >
                    {{ __('localization.children') }}
                </a>
                <a
                    href="{{ route('parent.account') }}"
                    @class([ 'parent-portal__nav-link relative z-10 rounded-xl px-3 py-2 text-sm font-semibold transition' , 'bg-white/15 text-white'=> $active === 'account',
                    'text-slate-300 hover:bg-white/5 hover:text-white' => $active !== 'account',
                    ])
                    @if($active === 'account') aria-current="page" @endif
                    >
                    {{ __('localization.account') }}
                </a>
                <a
                    href="{{ route('parent.billing') }}"
                    @class([ 'parent-portal__nav-link relative z-10 rounded-xl px-3 py-2 text-sm font-semibold transition' , 'bg-white/15 text-white'=> $active === 'billing', 'text-slate-300 hover:bg-white/5 hover:text-white' => $active !== 'billing' ])
                    @if($active === 'billing') aria-current="page" @endif
                    >
                    {{ __('localization.billing') }}
                </a>
            </nav>

            <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                <x-localization.language-switcher />

                <span class="parent-portal__account-name hidden text-sm lg:inline">
                    {{ auth()->user()->name }}
                </span>

                <div class="hidden md:block">
                    <x-child.layout.logout />
                </div>

                <button
                    type="button"
                    class="parent-portal__menu-toggle inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border transition focus:outline-none focus-visible:ring-2 focus-visible:ring-violet-500 focus-visible:ring-offset-2 md:hidden"
                    aria-label="{{ __('localization.toggle_navigation') }}"
                    aria-controls="parent-mobile-nav"
                    :aria-expanded="mobileMenuOpen.toString()"
                    @click="mobileMenuOpen = !mobileMenuOpen"
                >
                    <svg
                        x-show="!mobileMenuOpen"
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        class="h-5 w-5"
                        aria-hidden="true"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg
                        x-cloak
                        x-show="mobileMenuOpen"
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        class="h-5 w-5"
                        aria-hidden="true"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <nav
            id="parent-mobile-nav"
            x-cloak
            x-show="mobileMenuOpen"
            x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0 -translate-y-1"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-100"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-1"
            class="parent-portal__mobile-nav border-t px-4 py-3 md:hidden"
            aria-label="{{ __('localization.parent_navigation') }}"
            :inert="!mobileMenuOpen"
        >
            <div class="grid grid-cols-2 gap-2">
                <a
                    href="{{ route('parent.dashboard') }}"
                    @click="mobileMenuOpen = false"
                    @class([
                        'flex min-h-[44px] items-center rounded-xl px-3 py-2 text-sm font-semibold transition',
                        'border border-cyan-400/30 bg-cyan-500/20 text-cyan-200' => $active === 'overview',
                        'bg-white/5 text-slate-100 hover:bg-white/10' => $active !== 'overview',
                    ])
                    @if($active === 'overview') aria-current="page" @endif
                >
                    {{ __('localization.overview') }}
                </a>
                <a
                    href="{{ route('parent.children.index') }}"
                    @click="mobileMenuOpen = false"
                    @class([
                        'flex min-h-[44px] items-center rounded-xl px-3 py-2 text-sm font-semibold transition',
                        'border border-cyan-400/30 bg-cyan-500/20 text-cyan-200' => $active === 'children',
                        'bg-white/5 text-slate-100 hover:bg-white/10' => $active !== 'children',
                    ])
                    @if($active === 'children') aria-current="page" @endif
                >
                    {{ __('localization.children') }}
                </a>
                <a
                    href="{{ route('parent.account') }}"
                    @click="mobileMenuOpen = false"
                    @class([
                        'flex min-h-[44px] items-center rounded-xl px-3 py-2 text-sm font-semibold transition',
                        'border border-cyan-400/30 bg-cyan-500/20 text-cyan-200' => $active === 'account',
                        'bg-white/5 text-slate-100 hover:bg-white/10' => $active !== 'account',
                    ])
                    @if($active === 'account') aria-current="page" @endif
                >
                    {{ __('localization.account') }}
                </a>
                <a
                    href="{{ route('parent.billing') }}"
                    @click="mobileMenuOpen = false"
                    @class([
                        'flex min-h-[44px] items-center rounded-xl px-3 py-2 text-sm font-semibold transition',
                        'border border-cyan-400/30 bg-cyan-500/20 text-cyan-200' => $active === 'billing',
                        'bg-white/5 text-slate-100 hover:bg-white/10' => $active !== 'billing',
                    ])
                    @if($active === 'billing') aria-current="page" @endif
                >
                    {{ __('localization.billing') }}
                </a>
            </div>

            <div class="mt-3 flex items-center justify-between gap-3 border-t border-white/10 pt-3">
                <span class="truncate text-sm font-medium text-slate-300">
                    {{ auth()->user()->name }}
                </span>

                <x-child.layout.logout />
            </div>
        </nav>
    </header>
    <x-parent-portal.subscription-banner :hide="$active === 'billing'" />
    <x-parent-portal.verify-email-banner />
    <main class="parent-portal__main mx-auto w-full max-w-6xl px-4 py-5 sm:py-8">
        {{ $slot }}
    </main>
</div>