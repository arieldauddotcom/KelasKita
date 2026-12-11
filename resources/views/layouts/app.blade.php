<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'KelasKita')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-full flex-col bg-slate-100 text-slate-800 antialiased">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex w-full max-w-5xl flex-wrap items-center justify-between gap-4 px-4 py-4">
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <span class="grid size-9 place-items-center rounded-xl bg-indigo-600 font-bold text-white">K</span>
                <span>
                    <span class="block text-lg leading-tight font-semibold text-slate-900">KelasKita</span>
                    <span class="block text-xs text-slate-500">Info kelas & tugas kuliah</span>
                </span>
            </a>

            <nav class="flex items-center gap-1 rounded-xl bg-slate-100 p-1 text-sm font-medium">
                <a href="{{ url('/') }}" @class([
                    'rounded-lg px-3 py-1.5 transition',
                    'bg-white text-slate-900 shadow-sm' => request()->is('/'),
                    'text-slate-600 hover:text-slate-900' => ! request()->is('/'),
                ])>Beranda</a>
                <a href="{{ url('/tugas') }}" @class([
                    'rounded-lg px-3 py-1.5 transition',
                    'bg-white text-slate-900 shadow-sm' => request()->is('tugas*'),
                    'text-slate-600 hover:text-slate-900' => ! request()->is('tugas*'),
                ])>Tugas</a>
                <a href="{{ url('/mata-kuliah') }}" @class([
                    'rounded-lg px-3 py-1.5 transition',
                    'bg-white text-slate-900 shadow-sm' => request()->is('mata-kuliah*'),
                    'text-slate-600 hover:text-slate-900' => ! request()->is('mata-kuliah*'),
                ])>Mata Kuliah</a>
            </nav>
        </div>
    </header>

    <main class="mx-auto w-full max-w-5xl flex-1 px-4 py-8">
        @if (session('sukses'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                {{ session('sukses') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-slate-200 py-6 text-center text-xs text-slate-400">
        KelasKita · Waktu Indonesia Tengah (WITA)
    </footer>
</body>
</html>
