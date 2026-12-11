<div class="grid gap-4 sm:grid-cols-2">
    <label class="text-sm sm:col-span-2">
        <span class="mb-1 block font-medium text-slate-600">Judul tugas</span>
        <input type="text" name="judul" required maxlength="150"
               value="{{ old('judul', $tugas?->judul) }}"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        @error('judul')
            <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>
        @enderror
    </label>

    <label class="text-sm">
        <span class="mb-1 block font-medium text-slate-600">Mata kuliah</span>
        <select name="mata_kuliah_id" required
                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
            <option value="">Pilih mata kuliah</option>
            @foreach ($mataKuliah as $mk)
                <option value="{{ $mk->id }}" @selected((int) old('mata_kuliah_id', $tugas?->mata_kuliah_id ?? 0) === $mk->id)>
                    {{ $mk->kode }} — {{ $mk->nama }}
                </option>
            @endforeach
        </select>
        @error('mata_kuliah_id')
            <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>
        @enderror
    </label>

    <label class="text-sm">
        <span class="mb-1 block font-medium text-slate-600">Deadline (WITA)</span>
        <input type="datetime-local" name="deadline" required
               value="{{ old('deadline', $tugas?->deadline?->format('Y-m-d\TH:i')) }}"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        @error('deadline')
            <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>
        @enderror
    </label>

    <label class="text-sm">
        <span class="mb-1 block font-medium text-slate-600">Status</span>
        <select name="status"
                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
            @foreach (\App\Enums\StatusTugas::cases() as $status)
                <option value="{{ $status->value }}"
                    @selected(old('status', $tugas?->status?->value ?? \App\Enums\StatusTugas::Belum->value) === $status->value)>
                    {{ $status->label() }}
                </option>
            @endforeach
        </select>
        @error('status')
            <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>
        @enderror
    </label>

    <label class="text-sm sm:col-span-2">
        <span class="mb-1 block font-medium text-slate-600">
            Deskripsi <span class="text-slate-400">(opsional)</span>
        </span>
        <textarea name="deskripsi" rows="3" maxlength="2000"
                  class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('deskripsi', $tugas?->deskripsi) }}</textarea>
        @error('deskripsi')
            <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span>
        @enderror
    </label>
</div>
