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

    <label class="text-sm">
        <span class="mb-1 block font-medium text-slate-600">Dosen <span class="text-slate-400">(opsional)</span></span>
        <input type="text" name="dosen" maxlength="120"
               value="{{ old('dosen', $mataKuliah?->dosen) }}"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        @error('dosen')
            <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>
        @enderror
    </label>

    <div class="grid grid-cols-2 gap-4">
        <label class="text-sm">
            <span class="mb-1 block font-medium text-slate-600">SKS</span>
            <input type="number" name="sks" min="1" max="6"
                   value="{{ old('sks', $mataKuliah?->sks) }}"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            @error('sks')
                <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>
            @enderror
        </label>

        <label class="text-sm">
            <span class="mb-1 block font-medium text-slate-600">Warna</span>
            <input type="color" name="warna"
                   value="{{ old('warna', $mataKuliah?->warna ?? '#6366f1') }}"
                   class="h-10 w-full rounded-lg border border-slate-300 px-1 py-1">
            @error('warna')
                <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>
            @enderror
        </label>
    </div>
</div>
