<?php

namespace App\Http\Controllers;

use App\Http\Requests\JadwalKuliahRequest;
use App\Http\Requests\MataKuliahRequest;
use App\Models\JadwalKuliah;
use App\Models\MataKuliah;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class MataKuliahController extends Controller
{
    public function index(): View
    {
        $mataKuliah = MataKuliah::query()
            ->with(['jadwal' => fn ($query) => $query->orderBy('tanggal')->orderBy('jam_mulai')])
            ->withCount('tugas')
            ->orderBy('kode')
            ->get();

        return view('mata-kuliah.index', [
            'mataKuliah' => $mataKuliah,
        ]);
    }

    public function create(): View
    {
        return view('mata-kuliah.create');
    }

    public function store(MataKuliahRequest $request): RedirectResponse
    {
        MataKuliah::create($request->validated());

        return redirect()
            ->route('mata-kuliah.index')
            ->with('sukses', 'Mata kuliah berhasil ditambahkan.');
    }

    public function edit(MataKuliah $mataKuliah): View
    {
        return view('mata-kuliah.edit', [
            'mataKuliah' => $mataKuliah,
        ]);
    }

    public function update(MataKuliahRequest $request, MataKuliah $mataKuliah): RedirectResponse
    {
        $mataKuliah->update($request->validated());

        return redirect()
            ->route('mata-kuliah.index')
            ->with('sukses', 'Mata kuliah berhasil diperbarui.');
    }

    public function destroy(MataKuliah $mataKuliah): RedirectResponse
    {
        $mataKuliah->delete();

        return redirect()
            ->route('mata-kuliah.index')
            ->with('sukses', 'Mata kuliah beserta jadwal dan tugasnya berhasil dihapus.');
    }

    public function storeJadwal(JadwalKuliahRequest $request, MataKuliah $mataKuliah): RedirectResponse
    {
        $data = $request->validated();

        if ($data['metode'] === 'online') {
            $data['ruangan'] = null;
        } else {
            $data['tautan'] = null;
        }

        if ($mataKuliah->daftarDosen() === []) {
            $data['dosen'] = null;
        } elseif (empty($data['dosen'])) {
            $data['dosen'] = $mataKuliah->daftarDosen()[0];
        }

        $mataKuliah->jadwal()->create($data);

        return back()->with('sukses', 'Jadwal berhasil ditambahkan.');
    }

    public function destroyJadwal(MataKuliah $mataKuliah, JadwalKuliah $jadwal): RedirectResponse
    {
        abort_unless($jadwal->mata_kuliah_id === $mataKuliah->id, 404);

        $jadwal->delete();

        return back()->with('sukses', 'Jadwal berhasil dihapus.');
    }
}
