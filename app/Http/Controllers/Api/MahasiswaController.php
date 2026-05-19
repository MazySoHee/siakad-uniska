<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Mahasiswa; // <-- Wajib memanggil Model Mahasiswa

class MahasiswaController extends Controller
{
    public function index()
    {
        // Ambil semua data mahasiswa beserta nama prodi-nya
        $mahasiswa = Mahasiswa::with('prodi')->get();

        // Kembalikan data dalam format JSON
        return response()->json([
            'status' => 'success',
            'message' => 'Data Mahasiswa berhasil ditarik',
            'data' => $mahasiswa
        ], 200);
    }
}