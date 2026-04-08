<?php

namespace App\Http\Controllers;

use App\Models\business_verifications;
use Illuminate\Http\Request;

class PengajuanController extends Controller
{
    public function index()
    {
        $pengajuan = business_verifications::latest()->get();
        return response()->json([
            'message' => 'Pengajuan retrieved successfully.',
                'data' => $pengajuan
            ]);
    }

        public function update(Request $request, $id)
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
        

        $pengajuan = \App\Models\business_verifications::find($id);
        if (!$pengajuan) {
            return response()->json(['message' => 'Pengajuan not found.'], 404);
        }

        $pengajuan->update($request->all());
        return response()->json(['message' => 'Pengajuan updated successfully.']);

    }

    public function destroy($id)
    {
        $pengajuan = \App\Models\business_verifications::find($id);
        if (!$pengajuan) {
            return response()->json(['message' => 'Pengajuan not found.'], 404);
        }

        $pengajuan->delete();
        return response()->json(['message' => 'Pengajuan deleted successfully.']);
    }
}
