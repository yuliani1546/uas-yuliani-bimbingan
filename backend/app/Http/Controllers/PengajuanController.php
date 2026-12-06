<?php

namespace App\Http\Controllers;

use App\Http\Requests\AjukanPengajuanRequest;
use App\Http\Resources\PengajuanResource;
use App\Services\PengajuanService;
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

    public function store(AjukanPengajuanRequest $request, PengajuanService $pengajuanService): JsonResponse
    {
        $pengajuan = $pengajuanService->ajukan($request->validated(), $request->user());

        return response()->json([
            'data' => new PengajuanResource($pengajuan),
            'message' => 'Pengajuan berhasil dikirim.',
        ], 201);
    }

    public function batal(Request $request, int $id, PengajuanService $pengajuanService): JsonResponse
    {
        $pengajuan = $pengajuanService->batalkan($id, $request->user());

        return response()->json([
            'data' => new PengajuanResource($pengajuan),
            'message' => 'Pengajuan berhasil dibatalkan.',
        ]);
    }
}
