@extends('layouts.app')

@section('title', 'Papan Jadwal · KelasKita')

@section('content')
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">Papan Jadwal</h1>
            <p class="mt-1 text-sm text-slate-500">
                Jadwal kuliah mulai besok · {{ $zonaWaktu }}
            </p>
        </div>
        <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-700">
            7 hari ke depan
        </span>
    </div>

    @forelse ($hari as $entri)
        <section class="mb-7">
            <div class="mb-3 flex flex-wrap items-baseline gap-x-3 gap-y-1">
                <h2 class="text-lg font-semibold text-slate-900">{{ $entri['label'] }}</h2>
                <span class="text-sm text-slate-500">{{ $entri['judul'] }}</span>
                <span class="ml-auto text-xs text-slate-400">{{ $entri['jadwal']->count() }} kelas</span>
            </div>

            <div class="grid gap-3 sm:grid-cols-2">
                @foreach ($entri['jadwal'] as $jadwal)
                    <article class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-xs font-semibold" style="color: {{ $jadwal->mataKuliah->warna }}">
                                    {{ $jadwal->mataKuliah->kode }}
                                </p>
                                <h3 class="mt-0.5 leading-snug font-medium text-slate-900">
                                    {{ $jadwal->mataKuliah->nama }}
                                </h3>
                            </div>
                            <span class="shrink-0 rounded-lg bg-slate-100 px-2 py-1 text-xs font-medium text-slate-600">
                                {{ $jadwal->jamMulai() }}–{{ $jadwal->jamSelesai() }}
                            </span>
                        </div>

                        @if ($jadwal->ruangan || $jadwal->mataKuliah->dosen)
                            <p class="mt-3 flex flex-wrap gap-x-3 gap-y-1 text-xs text-slate-500">
                                @if ($jadwal->ruangan)
                                    <span>{{ $jadwal->ruangan }}</span>
                                @endif
                                @if ($jadwal->mataKuliah->dosen)
                                    <span>{{ $jadwal->mataKuliah->dosen }}</span>
                                @endif
                            </p>
                        @endif
                    </article>
                @endforeach
            </div>
        </section>
    @empty
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
            <p class="font-medium text-slate-700">Belum ada jadwal kuliah</p>
            <p class="mt-1 text-sm text-slate-500">
                Tambahkan mata kuliah dan jadwalnya supaya papan ini terisi.
            </p>
            <a href="{{ url('/mata-kuliah') }}"
               class="mt-5 inline-block rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                Kelola mata kuliah
            </a>
        </div>
    @endforelse
@endsection
