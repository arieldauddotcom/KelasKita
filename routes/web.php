<?php

use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\PapanJadwalController;
use App\Http\Controllers\TugasController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PapanJadwalController::class, 'index'])->name('papan');

Route::controller(TugasController::class)->group(function () {
    Route::get('/tugas', 'index')->name('tugas.index');
    Route::get('/tugas/create', 'create')->name('tugas.create');
    Route::post('/tugas', 'store')->name('tugas.store');
    Route::get('/tugas/{tugas}/edit', 'edit')->name('tugas.edit');
    Route::put('/tugas/{tugas}', 'update')->name('tugas.update');
    Route::patch('/tugas/{tugas}/status', 'ubahStatus')->name('tugas.status');
    Route::delete('/tugas/{tugas}', 'destroy')->name('tugas.destroy');
});

Route::controller(MataKuliahController::class)->group(function () {
    Route::get('/mata-kuliah', 'index')->name('mata-kuliah.index');
    Route::get('/mata-kuliah/create', 'create')->name('mata-kuliah.create');
    Route::post('/mata-kuliah', 'store')->name('mata-kuliah.store');
    Route::get('/mata-kuliah/{mataKuliah}/edit', 'edit')->name('mata-kuliah.edit');
    Route::put('/mata-kuliah/{mataKuliah}', 'update')->name('mata-kuliah.update');
    Route::delete('/mata-kuliah/{mataKuliah}', 'destroy')->name('mata-kuliah.destroy');
    Route::post('/mata-kuliah/{mataKuliah}/jadwal', 'storeJadwal')->name('mata-kuliah.jadwal.store');
    Route::delete('/mata-kuliah/{mataKuliah}/jadwal/{jadwal}', 'destroyJadwal')->name('mata-kuliah.jadwal.destroy');
});
