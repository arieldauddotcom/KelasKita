@extends('layouts.app')

@section('title', 'Daftar Tugas · KelasKita')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">Daftar Tugas</h1>
            <p class="mt-1 text-sm text-slate-500">Kelola deadline tugas per mata kuliah.</p>
        </div>
        <a href="{{ route('tugas.create') }}"
           class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
            + Tambah tugas
        </a>
    </div>

    <form method="GET" action="{{ route('tugas.index') }}"
          class="mb-6 flex flex-wrap items-end gap-3 rounded-xl border border-slate-200 bg-white p-4">
        <label class="text-sm">
            <span class="mb-1 block font-medium text-slate-600">Mata kuliah</span>
            <select name="mata_kuliah"
                    class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                <option value="">Semua</option>
                @foreach ($mataKuliah as $mk)
                    <option value="{{ $mk->id }}" @selected((int) request('mata_kuliah') === $mk->id)>
                        {{ $mk->kode }} — {{ $mk->nama }}
                    </option>
                @endforeach
            </select>
        </label>

        <label class="text-sm">
            <span class="mb-1 block font-medium text-slate-600">Status</span>
            <select name="status"
                    class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                <option value="">Semua</option>
                @foreach (\App\Enums\StatusTugas::cases() as $status)
                    <option value="{{ $status->value }}" @selected(request('status') === $status->value)>
                        {{ $status->label() }}
                    </option>
                @endforeach
            </select>
        </label>

        <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-900">
            Terapkan
        </button>

        @if (request()->hasAny(['status', 'mata_kuliah']))
            <a href="{{ route('tugas.index') }}" class="pb-2 text-sm text-slate-500 underline hover:text-slate-700">
                Reset filter
            </a>
        @endif
    </form>

    @if ($grup->every(fn ($daftar) => $daftar->isEmpty()))
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
            <p class="font-medium text-slate-700">Belum ada tugas</p>
            <p class="mt-1 text-sm text-slate-500">
                Tugas yang ditambahkan akan muncul di sini, diurutkan berdasarkan deadline.
            </p>
            <a href="{{ route('tugas.create') }}"
               class="mt-5 inline-block rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                Tambah tugas pertama
            </a>
        </div>
    @endif

    @foreach ($grup as $label => $daftar)
        @continue($daftar->isEmpty())

        <section class="mb-7">
            <h2 class="mb-3 flex items-center gap-2 text-xs font-semibold tracking-wide text-slate-500 uppercase">
                {{ $label }}
                <span class="rounded-full bg-slate-200 px-2 py-0.5 text-xs font-medium text-slate-600">
                    {{ $daftar->count() }}
                </span>
            </h2>

            <div class="space-y-3">
                @foreach ($daftar as $tugas)
                    <article class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="rounded-md px-2 py-0.5 text-xs font-semibold"
                                          style="background-color: {{ $tugas->mataKuliah->warna }}1a; color: {{ $tugas->mataKuliah->warna }}">
                                        {{ $tugas->mataKuliah->kode }}
                                    </span>
                                    <span class="text-xs text-slate-500">{{ $tugas->mataKuliah->nama }}</span>
                                    <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $tugas->status->badgeClasses() }}">
                                        {{ $tugas->status->labelSingkat() }}
                                    </span>
                                    @if ($tugas->sudahTerlambat())
                                        <span class="rounded-full bg-rose-600 px-2 py-0.5 text-xs font-medium text-white">
                                            Terlambat
                                        </span>
                                    @endif
                                </div>

                                <h3 @class([
                                    'mt-1 font-medium text-slate-900',
                                    'text-slate-400 line-through' => $tugas->status === \App\Enums\StatusTugas::Selesai,
                                ])>
                                    {{ $tugas->judul }}
                                </h3>

                                @if ($tugas->deskripsi)
                                    <p class="mt-1 text-sm break-words text-slate-500">{{ $tugas->deskripsi }}</p>
                                @endif

                                <p class="mt-2 text-xs text-slate-500">
                                    Deadline
                                    <span class="font-medium text-slate-700">
                                        {{ \App\Support\Tanggal::labelRelatif($tugas->deadline) }}
                                    </span>
                                    · {{ \App\Support\Tanggal::lengkap($tugas->deadline) }}
                                    · {{ $tugas->deadline->format('H:i') }} WITA
                                </p>
                            </div>

                            <div class="flex shrink-0 flex-wrap items-center gap-2">
                                <form method="POST" action="{{ route('tugas.status', $tugas) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status"
                                           value="{{ $tugas->status === \App\Enums\StatusTugas::Selesai ? 'belum' : 'selesai' }}">
                                    <button class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs font-medium text-slate-600 hover:bg-slate-50">
                                        {{ $tugas->status === \App\Enums\StatusTugas::Selesai ? 'Batalkan' : 'Tandai selesai' }}
                                    </button>
                                </form>

                                <a href="{{ route('tugas.edit', $tugas) }}"
                                   class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs font-medium text-slate-600 hover:bg-slate-50">
                                    Ubah
                                </a>

                                <form method="POST" action="{{ route('tugas.destroy', $tugas) }}"
                                      onsubmit="return confirm('Hapus tugas ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="rounded-lg border border-rose-200 px-2.5 py-1.5 text-xs font-medium text-rose-600 hover:bg-rose-50">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endforeach
@endsection
