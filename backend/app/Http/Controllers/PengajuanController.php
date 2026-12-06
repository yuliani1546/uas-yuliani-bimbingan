<?php

namespace App\Http\Controllers;

use App\Http\Resources\PengajuanResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PengajuanController extends Controller
{
    public function saya(Request $request): JsonResponse
    {
        $daftarPengajuan = $request->user()
            ->pengajuan()
            ->with('dosen')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'data' => PengajuanResource::collection($daftarPengajuan),
            'message' => 'Riwayat pengajuan.',
        ]);
    }
}
