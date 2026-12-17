<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Marketer dashboard' }} · LearnQuest</title>
    @vite('resources/css/app.css')
    @filamentStyles
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
    <header class="border-b border-white/10 bg-slate-900/80">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-4">
            <a href="{{ route('marketer.dashboard') }}" class="font-extrabold text-white">
                <span class="mr-2" aria-hidden="true">🚀</span>LearnQuest partners
            </a>
            <div class="flex items-center gap-4 text-sm">
                <span class="hidden text-slate-300 sm:inline">{{ auth()->user()->name }}</span>
                @auth
                    <form method="POST" action="{{ route('marketer.logout') }}">
                        @csrf
                        <button class="rounded-lg border border-white/15 px-3 py-2 font-semibold hover:bg-white/10">
                            Sign out
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </header>
    <main class="mx-auto max-w-6xl space-y-6 px-4 py-8">
        @if (session('status'))
            <p role="status" class="rounded-xl border border-emerald-400/30 bg-emerald-400/10 px-4 py-3 text-emerald-100">
                {{ session('status') }}
            </p>
        @endif
        {{ $slot }}
    </main>
    @filamentScripts
</body>
</html>
