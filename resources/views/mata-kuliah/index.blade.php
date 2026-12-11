@extends('layouts.app')

@section('title', 'Mata Kuliah · KelasKita')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">Mata Kuliah</h1>
            <p class="mt-1 text-sm text-slate-500">
                Data master mata kuliah beserta jadwal per tanggalnya — bisa tatap muka atau online.
            </p>
        </div>
        <a href="{{ route('mata-kuliah.create') }}"
           class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
            + Tambah mata kuliah
        </a>
    </div>

    @if ($errors->hasAny(['tanggal', 'jam_mulai', 'jam_selesai', 'metode', 'dosen', 'ruangan', 'tautan', 'catatan']))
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
                        {{ $mk->labelDosen() ?: 'Dosen belum diisi' }}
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
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1 py-1.5 text-sm">
                        <span class="w-44 shrink-0 font-medium text-slate-700">
                            {{ \App\Support\Tanggal::lengkap($jadwal->tanggal) }}
                        </span>
                        <span class="text-slate-600">{{ $jadwal->jamMulai() }}–{{ $jadwal->jamSelesai() }}</span>
                        <span class="rounded-full px-2 py-0.5 text-[11px] font-medium {{ $jadwal->metode->badgeClasses() }}">
                            {{ $jadwal->metode->label() }}
                        </span>

                        @if ($jadwal->metode === \App\Enums\MetodeKuliah::Online)
                            @if ($jadwal->tautan)
                                <a href="{{ $jadwal->tautan }}" target="_blank" rel="noopener"
                                   class="text-xs text-indigo-600 hover:underline">Buka tautan</a>
                            @endif
                        @elseif ($jadwal->ruangan)
                            <span class="text-xs text-slate-400">{{ $jadwal->ruangan }}</span>
                        @endif

                        @if ($jadwal->namaDosen())
                            <span class="text-xs text-slate-500">{{ $jadwal->namaDosen() }}</span>
                        @endif

                        @if ($jadwal->catatan)
                            <span class="text-xs text-slate-400">· {{ $jadwal->catatan }}</span>
                        @endif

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
                      class="jadwal-form mt-3 flex flex-wrap items-end gap-2 rounded-lg bg-slate-50 p-3">
                    @csrf
                    <label class="flex flex-col gap-1 text-[11px] font-medium text-slate-500">
                        Tanggal
                        <input type="date" name="tanggal" required
                               value="{{ now()->addDay()->toDateString() }}"
                               class="rounded-lg border border-slate-300 px-2 py-1.5 text-xs text-slate-700">
                    </label>
                    <label class="flex flex-col gap-1 text-[11px] font-medium text-slate-500">
                        Mulai
                        <input type="time" name="jam_mulai" value="08:00" required
                               class="rounded-lg border border-slate-300 px-2 py-1.5 text-xs text-slate-700">
                    </label>
                    <label class="flex flex-col gap-1 text-[11px] font-medium text-slate-500">
                        Selesai
                        <input type="time" name="jam_selesai" value="09:40" required
                               class="rounded-lg border border-slate-300 px-2 py-1.5 text-xs text-slate-700">
                    </label>
                    <label class="flex flex-col gap-1 text-[11px] font-medium text-slate-500">
                        Metode
                        <select name="metode" class="rounded-lg border border-slate-300 bg-white px-2 py-1.5 text-xs text-slate-700">
                            <option value="tatap-muka">Tatap muka</option>
                            <option value="online">Online</option>
                        </select>
                    </label>
                    @if (count($mk->daftarDosen()) > 1)
                        <label class="flex flex-col gap-1 text-[11px] font-medium text-slate-500">
                            Dosen
                            <select name="dosen" class="rounded-lg border border-slate-300 bg-white px-2 py-1.5 text-xs text-slate-700">
                                @foreach ($mk->daftarDosen() as $namaDosen)
                                    <option value="{{ $namaDosen }}">{{ $namaDosen }}</option>
                                @endforeach
                            </select>
                        </label>
                    @endif
                    <label data-metode="tatap-muka" class="flex flex-col gap-1 text-[11px] font-medium text-slate-500">
                        Ruangan
                        <input type="text" name="ruangan" maxlength="60" placeholder="Lab Komputer 1"
                               class="w-36 rounded-lg border border-slate-300 px-2 py-1.5 text-xs text-slate-700">
                    </label>
                    <label data-metode="online" class="hidden flex-col gap-1 text-[11px] font-medium text-slate-500">
                        Tautan kelas
                        <input type="url" name="tautan" maxlength="255" placeholder="https://meet.google.com/..."
                               class="w-56 rounded-lg border border-slate-300 px-2 py-1.5 text-xs text-slate-700">
                    </label>
                    <label class="flex flex-col gap-1 text-[11px] font-medium text-slate-500">
                        Catatan
                        <input type="text" name="catatan" maxlength="120" placeholder="mis. kelas pengganti"
                               class="w-40 rounded-lg border border-slate-300 px-2 py-1.5 text-xs text-slate-700">
                    </label>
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

    <script>
        document.querySelectorAll('.jadwal-form select[name="metode"]').forEach(function (select) {
            var form = select.closest('form');

            var perbarui = function () {
                form.querySelectorAll('[data-metode]').forEach(function (el) {
                    var cocok = el.dataset.metode === select.value;
                    el.classList.toggle('hidden', ! cocok);
                    el.classList.toggle('flex', cocok);
                });
            };

            select.addEventListener('change', perbarui);
            perbarui();
        });
    </script>
@endsection
