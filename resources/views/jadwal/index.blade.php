@extends('layouts.app')

@section('title', 'Beranda · KelasKita')

@section('content')
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">Papan Informasi</h1>
            <p class="mt-1 text-sm text-slate-500">
                Jadwal kuliah dan tugas yang menunggu · {{ $zonaWaktu }}
            </p>
        </div>
        <a href="{{ route('tugas.create') }}"
           class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
            + Tambah tugas
        </a>
    </div>

    <div class="grid gap-8 lg:grid-cols-5">
        <section class="lg:col-span-3">
            <div class="mb-4 flex items-baseline justify-between gap-3">
                <h2 class="text-lg font-semibold text-slate-900">Jadwal Kuliah</h2>
                <span class="text-xs text-slate-400">7 hari ke depan</span>
            </div>

            @forelse ($hari as $entri)
                <div class="mb-6">
                    <div class="mb-2 flex flex-wrap items-baseline gap-x-3 gap-y-1">
                        <h3 class="font-semibold text-slate-800">{{ $entri['label'] }}</h3>
                        <span class="text-sm text-slate-500">{{ $entri['judul'] }}</span>
                        <span class="ml-auto text-xs text-slate-400">{{ $entri['jadwal']->count() }} kelas</span>
                    </div>

                    <div class="grid gap-3 xl:grid-cols-2">
                        @foreach ($entri['jadwal'] as $jadwal)
                            <article class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <p class="text-xs font-semibold" style="color: {{ $jadwal->mataKuliah->warna }}">
                                            {{ $jadwal->mataKuliah->kode }}
                                        </p>
                                        <h4 class="mt-0.5 leading-snug font-medium text-slate-900">
                                            {{ $jadwal->mataKuliah->nama }}
                                        </h4>
                                    </div>
                                    <span class="shrink-0 rounded-lg bg-slate-100 px-2 py-1 text-xs font-medium text-slate-600">
                                        {{ $jadwal->jamMulai() }}–{{ $jadwal->jamSelesai() }}
                                    </span>
                                </div>

                                <div class="mt-3 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs">
                                    <span class="rounded-full px-2 py-0.5 font-medium {{ $jadwal->metode->badgeClasses() }}">
                                        {{ $jadwal->metode->label() }}
                                    </span>

                                    @if ($jadwal->metode === \App\Enums\MetodeKuliah::Online)
                                        @if ($jadwal->tautan)
                                            <a href="{{ $jadwal->tautan }}" target="_blank" rel="noopener"
                                               class="font-medium text-indigo-600 hover:underline">
                                                Buka kelas online
                                            </a>
                                        @endif
                                    @elseif ($jadwal->ruangan)
                                        <span class="text-slate-500">{{ $jadwal->ruangan }}</span>
                                    @endif

                                    @if ($jadwal->mataKuliah->dosen)
                                        <span class="text-slate-400">· {{ $jadwal->mataKuliah->dosen }}</span>
                                    @endif
                                </div>

                                @if ($jadwal->catatan)
                                    <p class="mt-2 rounded-lg bg-amber-50 px-2 py-1 text-xs text-amber-700">
                                        {{ $jadwal->catatan }}
                                    </p>
                                @endif
                            </article>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
                    <p class="font-medium text-slate-700">Belum ada jadwal kuliah</p>
                    <p class="mt-1 text-sm text-slate-500">
                        Tambahkan mata kuliah dan jadwalnya supaya papan ini terisi.
                    </p>
                    <a href="{{ url('/mata-kuliah') }}"
                       class="mt-4 inline-block rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                        Kelola mata kuliah
                    </a>
                </div>
            @endforelse
        </section>

        <section class="lg:col-span-2">
            <div class="mb-4 flex items-baseline justify-between gap-3">
                <h2 class="text-lg font-semibold text-slate-900">Tugas</h2>
                <a href="{{ route('tugas.index') }}"
                   class="text-xs font-medium text-indigo-600 hover:underline">
                    Semua tugas →
                </a>
            </div>

            @if ($grupTugas->every(fn ($daftar) => $daftar->isEmpty()))
                <div class="rounded-xl border border-dashed border-slate-300 bg-white px-4 py-10 text-center">
                    <p class="text-sm font-medium text-slate-700">Belum ada tugas aktif</p>
                    <a href="{{ route('tugas.create') }}"
                       class="mt-2 inline-block text-xs text-indigo-600 underline">
                        Tambah tugas
                    </a>
                </div>
            @endif

            @foreach ($grupTugas as $label => $daftar)
                @continue($daftar->isEmpty())

                <div class="mb-5">
                    <p @class([
                        'mb-2 flex items-center gap-2 text-[11px] font-semibold tracking-wide uppercase',
                        'text-rose-600' => $label === \App\Support\GrupTugas::TENGGAT_LEWAT,
                        'text-slate-500' => $label !== \App\Support\GrupTugas::TENGGAT_LEWAT,
                    ])>
                        {{ $label }}
                        <span class="rounded-full bg-slate-200 px-1.5 text-[10px] font-medium text-slate-600">
                            {{ $daftar->count() }}
                        </span>
                    </p>

                    <div class="space-y-2">
                        @foreach ($daftar as $tugas)
                            <a href="{{ route('tugas.edit', $tugas) }}"
                               class="block rounded-lg border border-slate-200 bg-white px-3 py-2 transition hover:border-indigo-300">
                                <div class="flex items-center gap-2">
                                    <span class="size-2 shrink-0 rounded-full"
                                          style="background-color: {{ $tugas->mataKuliah->warna }}"></span>
                                    <span class="text-[11px] font-semibold text-slate-500">
                                        {{ $tugas->mataKuliah->kode }}
                                    </span>
                                    <span @class([
                                        'ml-auto text-[11px] font-medium',
                                        'text-rose-600' => $tugas->tenggatLewat(),
                                        'text-slate-500' => ! $tugas->tenggatLewat(),
                                    ])>
                                        {{ \App\Support\Tanggal::labelRelatif($tugas->deadline) }}
                                    </span>
                                </div>
                                <p class="mt-0.5 line-clamp-2 text-sm text-slate-800">{{ $tugas->judul }}</p>
                                <p class="text-[11px] text-slate-400">
                                    {{ \App\Support\Tanggal::hari($tugas->deadline) }},
                                    {{ $tugas->deadline->format('H:i') }} WITA
                                </p>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </section>
    </div>
@endsection
