<?php

namespace App\Http\Controllers;

use App\Http\Requests\AjukanPengajuanRequest;
use App\Http\Requests\DaftarPengajuanRequest;
use App\Http\Requests\TolakPengajuanRequest;
use App\Http\Resources\PengajuanKaprodiResource;
use App\Http\Resources\PengajuanResource;
use App\Models\Pengajuan;
use App\Services\PengajuanService;
use App\Services\PersetujuanService;
use Illuminate\Database\Eloquent\Builder;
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

    public function index(DaftarPengajuanRequest $request): JsonResponse
    {
        $filter = $request->validated();

        $daftarPengajuan = Pengajuan::query()
            ->with(['mahasiswa', 'dosen'])
            ->when(isset($filter['status']), fn (Builder $query): Builder => $query->where('status', $filter['status']))
            ->when(isset($filter['dosen_id']), fn (Builder $query): Builder => $query->where('dosen_id', $filter['dosen_id']))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'data' => PengajuanKaprodiResource::collection($daftarPengajuan),
            'message' => 'Daftar pengajuan.',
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

    public function setujui(Request $request, int $id, PersetujuanService $persetujuanService): JsonResponse
    {
        $pengajuan = $persetujuanService->setujui($id, $request->user());

        return response()->json([
            'data' => new PengajuanKaprodiResource($pengajuan),
            'message' => 'Pengajuan disetujui.',
        ]);
    }

    public function tolak(TolakPengajuanRequest $request, int $id, PersetujuanService $persetujuanService): JsonResponse
    {
        $pengajuan = $persetujuanService->tolak($id, $request->validated('alasan'), $request->user());

        return response()->json([
            'data' => new PengajuanKaprodiResource($pengajuan),
            'message' => 'Pengajuan ditolak.',
        ]);
    }
}
