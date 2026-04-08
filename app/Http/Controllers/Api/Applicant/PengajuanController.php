<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PengajuanController extends Controller
{
    public function index()
    {
        return response()->json([
            'message' => 'Hello, this is the PengajuanController index method.',
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|string|max:255',
            'nama_usaha' => 'required|string|max:255',
            'nib' => 'required|numeric|min:0',
            'npwp' => 'required|numeric|min:0',
            'omset_bulanan' => 'required|numeric|min:0',
            'jumlah_karyawan' => 'required|numeric|min:0',
            'lama_usaha_tahun' => 'required|numeric|min:0',
            'status' => 'required|string|max:255',
            'reject_reason' => 'nullable|string|max:255',
        ]);

        $pengajuan = \App\Models\business_verifications::create([
            'user_id' => $request->input('user_id'),
            'nama_usaha' => $request->input('nama_usaha'),
            'nib' => $request->input('nib'),
            'npwp' => $request->input('npwp'),
            'omset_bulanan' => $request->input('omset_bulanan'),
            'jumlah_karyawan' => $request->input('jumlah_karyawan'),
            'lama_usaha_tahun' => $request->input('lama_usaha_tahun'),
            'status' => $request->input('status'),
            'reject_reason' => $request->input('reject_reason'),
        ]);
        return response()->json([
            'message' => 'pengajuan berhasil dibuat.',
            'data' => $pengajuan,
        ]);
    }
}
