@extends('layouts.app')

@section('title', 'Tambah Tugas · KelasKita')

@section('content')
    <div class="mb-6">
        <a href="{{ route('tugas.index') }}" class="text-sm text-slate-500 hover:text-slate-700">
            ← Kembali ke daftar tugas
        </a>
        <h1 class="mt-2 text-2xl font-semibold text-slate-900">Tambah Tugas</h1>
    </div>

    @if ($mataKuliah->isEmpty())
        <div class="mb-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
            Belum ada mata kuliah.
            <a href="{{ url('/mata-kuliah') }}" class="font-medium underline">Tambahkan dulu</a>
            sebelum membuat tugas.
        </div>
    @endif

    <form method="POST" action="{{ route('tugas.store') }}"
          class="rounded-2xl border border-slate-200 bg-white p-4 sm:p-6">
        @csrf
        @include('tugas._form', ['tugas' => null])

        <div class="mt-6 flex flex-wrap gap-2">
            <button class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                Simpan tugas
            </button>
            <a href="{{ route('tugas.index') }}"
               class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">
                Batal
            </a>
        </div>
    </form>
@endsection
