<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\IdentitasPenduduk;
use Illuminate\Http\Request;

class IdentitasPendudukController extends Controller
{
    // Fungsi untuk mengambil SEMUA data
    public function index()
    {
        $data = IdentitasPenduduk::all();
        return response()->json($data);
    }

    // Fungsi untuk MENYIMPAN data baru
    public function store(Request $request)
    {
        // Validasi data (contoh sederhana)
        $validatedData = $request->validate([
            'NIK' => 'required|string|size:16|unique:identitas_penduduk',
            'nama' => 'required|string|max:100',
            'alamat' => 'required|string',
            // ... tambahkan validasi lain
        ]);

        $penduduk = IdentitasPenduduk::create($validatedData);

        // Nanti di sini kita akan tambahkan kode untuk kirim ke Kafka
        // Kafka::publish('kependudukan_created', $penduduk->toJson());

        return response()->json($penduduk, 201); // 201 = Created
    }

    // Fungsi untuk mengambil SATU data berdasarkan NIK
    public function show(IdentitasPenduduk $identitasPenduduk)
    {
        // Laravel otomatis mencari data berdasarkan NIK
        // karena kita sudah set $primaryKey = 'NIK' di Model
        return response()->json($identitasPenduduk);
    }

    // Fungsi untuk MENGUBAH data yang ada
    public function update(Request $request, IdentitasPenduduk $identitasPenduduk)
    {
        $validatedData = $request->validate([
            'nama' => 'string|max:100',
            'alamat' => 'string',
            // ... validasi lain
        ]);

        $identitasPenduduk->update($validatedData);

        // Nanti di sini kita kirim event update ke Kafka
        // Kafka::publish('kependudukan_updated', $identitasPenduduk->toJson());

        return response()->json($identitasPenduduk);
    }

    // Fungsi untuk MENGHAPUS data
    public function destroy(IdentitasPenduduk $identitasPenduduk)
    {
        $identitasPenduduk->delete();

        // Nanti di sini kita kirim event delete ke Kafka
        // Kafka::publish('kependudukan_deleted', $identitasPenduduk->toJson());

        return response()->json(null, 204); // 204 = No Content
    }
}
