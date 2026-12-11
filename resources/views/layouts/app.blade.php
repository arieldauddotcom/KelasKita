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
        <div class="mx-auto flex w-full max-w-5xl flex-wrap items-center justify-between gap-3 px-4 py-3 sm:gap-4 sm:py-4">
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <span class="grid size-9 place-items-center rounded-xl bg-indigo-600 font-bold text-white">K</span>
                <span>
                    <span class="block text-lg leading-tight font-semibold text-slate-900">KelasKita</span>
                    <span class="block text-xs text-slate-500">Info kelas & tugas kuliah</span>
                </span>
            </a>

            <div class="flex items-center gap-3">
                <nav class="flex items-center gap-0.5 rounded-xl bg-slate-100 p-1 text-[13px] font-medium sm:gap-1 sm:text-sm">
                    <a href="{{ url('/') }}" @class([
                        'rounded-lg px-2.5 py-1.5 transition sm:px-3',
                        'bg-white text-slate-900 shadow-sm' => request()->is('/'),
                        'text-slate-600 hover:text-slate-900' => ! request()->is('/'),
                    ])>Beranda</a>
                    <a href="{{ url('/tugas') }}" @class([
                        'rounded-lg px-2.5 py-1.5 transition sm:px-3',
                        'bg-white text-slate-900 shadow-sm' => request()->is('tugas*'),
                        'text-slate-600 hover:text-slate-900' => ! request()->is('tugas*'),
                    ])>Tugas</a>
                    <a href="{{ url('/mata-kuliah') }}" @class([
                        'rounded-lg px-2.5 py-1.5 transition sm:px-3',
                        'bg-white text-slate-900 shadow-sm' => request()->is('mata-kuliah*'),
                        'text-slate-600 hover:text-slate-900' => ! request()->is('mata-kuliah*'),
                    ])>Mata Kuliah</a>
                </nav>

                <button
                    type="button"
                    id="tombol-identitas"
                    aria-label="Lihat identitas pembuat"
                    aria-haspopup="dialog"
                    class="grid size-9 place-items-center rounded-full border border-slate-200 text-slate-500 transition hover:border-indigo-300 hover:text-indigo-600 focus:outline-2 focus:outline-offset-2 focus:outline-indigo-600"
                >
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 16v-4" />
                        <path d="M12 8h.01" />
                    </svg>
                </button>
            </div>
        </div>
    </header>

    <main class="mx-auto w-full max-w-5xl flex-1 px-4 py-6 sm:py-8">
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

    <div
        id="modal-identitas"
        role="dialog"
        aria-modal="true"
        aria-labelledby="modal-identitas-judul"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/40 p-4"
    >
        <div class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-xl">
            <div class="flex items-start justify-between gap-4">
                <h2 id="modal-identitas-judul" class="text-base font-semibold text-slate-900">Identitas</h2>
                <button
                    type="button"
                    data-tutup-identitas
                    aria-label="Tutup"
                    class="-mt-1 -mr-1 grid size-7 place-items-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
                >
                    &times;
                </button>
            </div>

            <dl class="mt-4 space-y-3 text-sm">
                <div>
                    <dt class="text-xs font-medium tracking-wide text-slate-500 uppercase">Nama</dt>
                    <dd class="mt-0.5 font-medium text-slate-900">MOHAMAD NAZRIL R. DAUD</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium tracking-wide text-slate-500 uppercase">NIM</dt>
                    <dd class="mt-0.5 font-medium text-slate-900">531424083</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium tracking-wide text-slate-500 uppercase">Kelas</dt>
                    <dd class="mt-0.5 font-medium text-slate-900">D</dd>
                </div>
            </dl>

            <p class="mt-5 text-xs text-slate-400">Tertutup otomatis dalam beberapa detik.</p>
        </div>
    </div>
</body>
</html>
