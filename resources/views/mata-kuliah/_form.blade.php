@php
    $daftarDosen = old('dosen', $mataKuliah?->daftarDosen() ?? ['']);
    $daftarDosen = count($daftarDosen) > 0 ? $daftarDosen : [''];
@endphp

<div class="grid gap-4 sm:grid-cols-2">
    <label class="text-sm">
        <span class="mb-1 block font-medium text-slate-600">Kode</span>
        <input type="text" name="kode" required maxlength="20"
               value="{{ old('kode', $mataKuliah?->kode) }}"
               placeholder="IF201"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        @error('kode')
            <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>
        @enderror
    </label>

    <label class="text-sm">
        <span class="mb-1 block font-medium text-slate-600">Nama mata kuliah</span>
        <input type="text" name="nama" required maxlength="120"
               value="{{ old('nama', $mataKuliah?->nama) }}"
               placeholder="Struktur Data"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        @error('nama')
            <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>
        @enderror
    </label>

    <div class="text-sm sm:col-span-2">
        <span class="mb-1 block font-medium text-slate-600">
            Dosen <span class="font-normal text-slate-400">(bisa lebih dari satu, mis. team teaching)</span>
        </span>

        <div id="daftar-dosen" class="space-y-2">
            @foreach ($daftarDosen as $nama)
                <div class="flex gap-2">
                    <input type="text" name="dosen[]" required maxlength="120"
                           value="{{ $nama }}" placeholder="Nama dosen"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <button type="button"
                            class="hapus-dosen shrink-0 rounded-lg border border-slate-300 px-3 py-2 text-xs font-medium text-slate-600 hover:bg-slate-50">
                        Hapus
                    </button>
                </div>
            @endforeach
        </div>

        <button type="button" id="tambah-dosen"
                class="mt-2 text-sm font-medium text-indigo-600 hover:underline">
            + Tambah dosen
        </button>

        @error('dosen')
            <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>
        @enderror
        @error('dosen.*')
            <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>
        @enderror
    </div>

    <label class="text-sm">
        <span class="mb-1 block font-medium text-slate-600">SKS</span>
        <input type="number" name="sks" min="1" max="6"
               value="{{ old('sks', $mataKuliah?->sks) }}"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        @error('sks')
            <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>
        @enderror
    </label>
</div>

<script>
    (function () {
        var wadah = document.getElementById('daftar-dosen');
        var tombolTambah = document.getElementById('tambah-dosen');

        if (! wadah || ! tombolTambah) {
            return;
        }

        tombolTambah.addEventListener('click', function () {
            var baris = wadah.firstElementChild.cloneNode(true);
            baris.querySelector('input').value = '';
            wadah.appendChild(baris);
        });

        wadah.addEventListener('click', function (event) {
            var tombol = event.target.closest('.hapus-dosen');

            if (! tombol || wadah.children.length < 2) {
                return;
            }

            tombol.parentElement.remove();
        });
    })();
</script>
