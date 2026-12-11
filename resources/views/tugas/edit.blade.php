@extends('layouts.app')

@section('title', 'Ubah Tugas · KelasKita')

@section('content')
    <div class="mb-6">
        <a href="{{ route('tugas.index') }}" class="text-sm text-slate-500 hover:text-slate-700">
            ← Kembali ke daftar tugas
        </a>
        <h1 class="mt-2 text-2xl font-semibold text-slate-900">Ubah Tugas</h1>
        <p class="mt-1 text-sm text-slate-500">{{ $tugas->mataKuliah->kode }} — {{ $tugas->mataKuliah->nama }}</p>
    </div>

    <form method="POST" action="{{ route('tugas.update', $tugas) }}"
          class="rounded-2xl border border-slate-200 bg-white p-4 sm:p-6">
        @csrf
        @method('PUT')
        @include('tugas._form', ['tugas' => $tugas])

        <div class="mt-6 flex flex-wrap gap-2">
            <button class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                Simpan perubahan
            </button>
            <a href="{{ route('tugas.index') }}"
               class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">
                Batal
            </a>
        </div>
    </form>
@endsection
