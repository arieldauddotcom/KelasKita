<?php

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
