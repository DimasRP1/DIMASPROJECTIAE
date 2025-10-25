<?php

use App\Http\Controllers\Api\IdentitasPendudukController;
use Illuminate\Support\Facades\Route;

// Ini cara cepat mendaftarkan semua fungsi (index, store, show, update, destroy)
Route::apiResource('penduduk', IdentitasPendudukController::class)
     ->parameters(['penduduk' => 'identitasPenduduk']); // Memberitahu Laravel nama parameter

// Alamat URL yang akan dibuat:
// GET    /api/penduduk          -> (index) Ambil semua data
// POST   /api/penduduk          -> (store) Simpan data baru
// GET    /api/penduduk/{NIK}    -> (show) Ambil data spesifik
// PUT    /api/penduduk/{NIK}    -> (update) Update data
// DELETE /api/penduduk/{NIK}    -> (destroy) Hapus data
