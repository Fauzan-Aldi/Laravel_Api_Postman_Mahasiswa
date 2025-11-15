<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class MahasiswaApiController extends Controller
{
    // =================== UNTUK API ===================
    public function apiIndex()
    {
        $mahasiswas = Mahasiswa::all();

        return response()->json([
            'status' => true,
            'message' => 'Berhasil mengambil semua data mahasiswa',
            'data' => $mahasiswas
        ]);
    }


    public function apiShow($nim)
    {
        $mahasiswa = Mahasiswa::find($nim);

        if (!$mahasiswa) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Data mahasiswa berhasil ditemukan',
            'data' => $mahasiswa
        ]);
    }

public function apiStore(Request $request)
{
    $request->validate([
        'nim' => 'required',
        'nama' => 'required',
        'jurusan' => 'required',
        'angkatan' => 'required',
        'no_hp' => 'required',
        'alamat' => 'required'
    ]);

    // Cek apakah NIM sudah ada
    if (Mahasiswa::where('nim', $request->nim)->exists()) {
        return response()->json([
            'status' => false,
            'message' => 'NIM sudah digunakan'
        ], 400);
    }

    try {
        $mahasiswa = Mahasiswa::create($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil ditambahkan',
            'data' => $mahasiswa
        ], 201);
    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => 'Terjadi kesalahan pada server'
        ], 500);
    }
}

    public function apiUpdate(Request $request, $nim)
    {
        $mahasiswa = Mahasiswa::find($nim);

        if (!$mahasiswa) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $mahasiswa->update($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil diperbarui',
            'data' => $mahasiswa
        ]);
    }

    public function apiDelete($nim)
    {
        $mahasiswa = Mahasiswa::find($nim);

        if (!$mahasiswa) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $mahasiswa->delete();

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil dihapus'
        ]);
    }

    public function apiSearch(Request $request)
    {
        $query = Mahasiswa::query();

        if ($request->filled('nama')) {
            $query->where('nama', 'LIKE', '%' . $request->nama . '%');
        }

        if ($request->filled('jurusan')) {
            $query->orWhere('jurusan', 'LIKE', '%' . $request->jurusan . '%');
        }

        $results = $query->get();

        if ($results->isEmpty()) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Data mahasiswa ditemukan',
            'data' => $results
        ]);
    }
}