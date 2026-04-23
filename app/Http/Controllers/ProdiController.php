<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prodi; // Pastikan namespace model benar
use Illuminate\Support\Facades\Validator;

class ProdiController extends Controller
{
    /**
     * Menampilkan semua data prodi
     */
    public function index()
    {
        // Menggunakan all() atau get() sama saja
        $prodi = Prodi::all(); 
        return response()->json($prodi, 200);
    }

    /**
     * Menyimpan data prodi baru
     */
    public function store(Request $request)
    {
        // PERBAIKAN: Gunakan 'nama_prodi' sesuai ERD kamu
        $validator = Validator::make($request->all(), [
            'nama_prodi' => 'required',
            'singkatan'  => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Simpan data
        $prodi = Prodi::create($request->all());

        if ($prodi) {
            return response()->json([
                'status' => 'success',
                'data'   => $prodi // Mengembalikan data yang baru dibuat adalah praktik API yang baik
            ], 201);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Gagal menyimpan data',
        ], 500);
    }

    /**
     * Memperbarui data prodi
     */
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'nama_prodi' => 'required',
            'singkatan'  => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $prodi = Prodi::find($id);

        if (!$prodi) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak ditemukan',
            ], 404); // Standar API untuk data tidak ditemukan adalah 404
        }

        $prodi->update($request->all());

        return response()->json([
            'status' => 'success',
            'data'   => $prodi
        ], 200);
    }

    /**
     * Menghapus data prodi
     */
    public function destroy(string $id)
    {
        $prodi = Prodi::find($id);

        if (!$prodi) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        $prodi->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Data berhasil dihapus',
        ], 200);
    }
}