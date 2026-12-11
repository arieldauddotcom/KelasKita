<?php

namespace App\Http\Controllers;

use App\Enums\StatusTugas;
use App\Http\Requests\StoreTugasRequest;
use App\Models\MataKuliah;
use App\Models\Tugas;
use App\Support\GrupTugas;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TugasController extends Controller
{
    public function index(Request $request): View
    {
        $filterStatus = StatusTugas::tryFrom((string) $request->query('status'));
        $filterMataKuliah = $request->integer('mata_kuliah');

        $tugas = Tugas::query()
            ->with('mataKuliah')
            ->when($filterStatus, fn ($query) => $query->where('status', $filterStatus->value))
            ->when($filterMataKuliah > 0, fn ($query) => $query->where('mata_kuliah_id', $filterMataKuliah))
            ->orderBy('deadline')
            ->get();

        return view('tugas.index', [
            'grup' => GrupTugas::kelompokkan($tugas),
            'mataKuliah' => MataKuliah::orderBy('nama')->get(),
        ]);
    }

    public function create(): View
    {
        return view('tugas.create', [
            'mataKuliah' => MataKuliah::orderBy('nama')->get(),
        ]);
    }

    public function store(StoreTugasRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['deadline'] = CarbonImmutable::parse($data['deadline']);

        Tugas::create($data);

        return redirect()
            ->route('tugas.index')
            ->with('sukses', 'Tugas berhasil ditambahkan.');
    }

    public function edit(Tugas $tugas): View
    {
        return view('tugas.edit', [
            'tugas' => $tugas,
            'mataKuliah' => MataKuliah::orderBy('nama')->get(),
        ]);
    }

    public function update(StoreTugasRequest $request, Tugas $tugas): RedirectResponse
    {
        $data = $request->validated();
        $data['deadline'] = CarbonImmutable::parse($data['deadline']);

        $tugas->update($data);

        return redirect()
            ->route('tugas.index')
            ->with('sukses', 'Tugas berhasil diperbarui.');
    }

    public function ubahStatus(Request $request, Tugas $tugas): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::enum(StatusTugas::class)],
        ], [
            'status.required' => 'Status tidak boleh kosong.',
        ]);

        $tugas->update(['status' => $data['status']]);

        return back()->with('sukses', 'Status tugas diperbarui.');
    }

    public function destroy(Tugas $tugas): RedirectResponse
    {
        $tugas->delete();

        return redirect()
            ->route('tugas.index')
            ->with('sukses', 'Tugas berhasil dihapus.');
    }
}
