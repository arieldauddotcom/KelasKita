@extends('layouts.app')

@section('title', 'Mata Kuliah · KelasKita')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">Mata Kuliah</h1>
            <p class="mt-1 text-sm text-slate-500">Kelola daftar mata kuliah dan jadwal kuliahnya.</p>
        </div>
        <a href="{{ route('mata-kuliah.create') }}"
           class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
            + Tambah mata kuliah
        </a>
    </div>

    @if ($errors->hasAny(['hari', 'jam_mulai', 'jam_selesai', 'ruangan']))
        <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
            {{ $errors->first() }}
        </div>
    @endif

    @forelse ($mataKuliah as $mk)
        <article class="mb-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-xs font-semibold" style="color: {{ $mk->warna }}">{{ $mk->kode }}</p>
                    <h2 class="font-medium text-slate-900">{{ $mk->nama }}</h2>
                    <p class="mt-0.5 text-xs text-slate-500">
                        {{ $mk->dosen ?: 'Dosen belum diisi' }}
                        · {{ $mk->sks ? $mk->sks.' SKS' : 'SKS belum diisi' }}
                        · {{ $mk->tugas_count }} tugas
                    </p>
                </div>

                <div class="flex shrink-0 items-center gap-2">
                    <a href="{{ route('mata-kuliah.edit', $mk) }}"
                       class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs font-medium text-slate-600 hover:bg-slate-50">
                        Ubah
                    </a>
                    <form method="POST" action="{{ route('mata-kuliah.destroy', $mk) }}"
                          onsubmit="return confirm('Hapus mata kuliah ini beserta jadwal dan tugasnya?')">
                        @csrf
                        @method('DELETE')
                        <button class="rounded-lg border border-rose-200 px-2.5 py-1.5 text-xs font-medium text-rose-600 hover:bg-rose-50">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>

            <div class="mt-4 border-t border-slate-100 pt-3">
                <p class="mb-2 text-xs font-semibold tracking-wide text-slate-400 uppercase">Jadwal</p>

                @forelse ($mk->jadwal as $jadwal)
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1 py-1 text-sm">
                        <span class="font-medium text-slate-700">{{ $jadwal->namaHari() }}</span>
                        <span class="text-slate-600">{{ $jadwal->jamMulai() }}–{{ $jadwal->jamSelesai() }}</span>
                        <span class="text-xs text-slate-400">{{ $jadwal->ruangan }}</span>
                        <form method="POST"
                              action="{{ route('mata-kuliah.jadwal.destroy', [$mk, $jadwal]) }}"
                              class="ml-auto">
                            @csrf
                            @method('DELETE')
                            <button class="text-xs text-rose-600 hover:underline">Hapus</button>
                        </form>
                    </div>
                @empty
                    <p class="text-xs text-slate-400">Belum ada jadwal.</p>
                @endforelse

                <form method="POST" action="{{ route('mata-kuliah.jadwal.store', $mk) }}"
                      class="mt-3 flex flex-wrap items-end gap-2">
                    @csrf
                    <select name="hari" class="rounded-lg border border-slate-300 bg-white px-2 py-1.5 text-xs">
                        @for ($i = 1; $i <= 7; $i++)
                            <option value="{{ $i }}">{{ \App\Support\Tanggal::namaHari($i) }}</option>
                        @endfor
                    </select>
                    <input type="time" name="jam_mulai" value="08:00" required
                           class="rounded-lg border border-slate-300 px-2 py-1.5 text-xs">
                    <input type="time" name="jam_selesai" value="09:40" required
                           class="rounded-lg border border-slate-300 px-2 py-1.5 text-xs">
                    <input type="text" name="ruangan" placeholder="Ruangan" maxlength="60"
                           class="w-32 rounded-lg border border-slate-300 px-2 py-1.5 text-xs">
                    <button class="rounded-lg bg-slate-800 px-3 py-1.5 text-xs font-medium text-white hover:bg-slate-900">
                        + Jadwal
                    </button>
                </form>
            </div>
        </article>
    @empty
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
            <p class="font-medium text-slate-700">Belum ada mata kuliah</p>
            <p class="mt-1 text-sm text-slate-500">Tambahkan mata kuliah dulu agar bisa membuat jadwal dan tugas.</p>
            <a href="{{ route('mata-kuliah.create') }}"
               class="mt-5 inline-block rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                Tambah mata kuliah
            </a>
        </div>
    @endforelse
@endsection
