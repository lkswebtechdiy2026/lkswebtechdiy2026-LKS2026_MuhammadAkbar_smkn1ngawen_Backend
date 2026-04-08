<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\business_verifications;

class PengajuanController extends Controller
{
    public function index()
    {

    $pengajuan = business_verifications::latest()->get();
        return response()->json([
            'message' => 'Hello, this is the PengajuanController index method.',
            'data' => $pengajuan
        ]);
    }

    public function show($id)
    {
        $pengajuan = business_verifications::find($id);
        if (!$pengajuan) {
            return response()->json(['message' => 'Pengajuan not found.'], 404);
        }
        return response()->json([
            'message' => 'Pengajuan retrieved successfully.',
            'data' => $pengajuan
        ]);
    }
}
