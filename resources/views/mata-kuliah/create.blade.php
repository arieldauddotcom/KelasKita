@extends('layouts.app')

@section('title', 'Tambah Mata Kuliah · KelasKita')

@section('content')
    <div class="mb-6">
        <a href="{{ route('mata-kuliah.index') }}" class="text-sm text-slate-500 hover:text-slate-700">
            ← Kembali ke daftar mata kuliah
        </a>
        <h1 class="mt-2 text-2xl font-semibold text-slate-900">Tambah Mata Kuliah</h1>
    </div>

    <form method="POST" action="{{ route('mata-kuliah.store') }}"
          class="rounded-2xl border border-slate-200 bg-white p-4 sm:p-6">
        @csrf
        @include('mata-kuliah._form', ['mataKuliah' => null])

        <div class="mt-6 flex flex-wrap gap-2">
            <button class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                Simpan mata kuliah
            </button>
            <a href="{{ route('mata-kuliah.index') }}"
               class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">
                Batal
            </a>
        </div>
    </form>
@endsection
