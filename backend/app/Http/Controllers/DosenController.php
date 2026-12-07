<?php

namespace App\Http\Controllers;

use App\Http\Requests\UbahKuotaRequest;
use App\Http\Resources\DosenResource;
use App\Models\Dosen;
use App\Services\DosenService;
use Illuminate\Http\JsonResponse;

class DosenController extends Controller
{
    public function index(): JsonResponse
    {
        $daftarDosen = Dosen::orderBy('nama')->get();

        return response()->json([
            'data' => DosenResource::collection($daftarDosen),
            'message' => 'Daftar dosen.',
        ]);
    }

    public function ubahKuota(UbahKuotaRequest $request, int $id, DosenService $dosenService): JsonResponse
    {
        $dosen = $dosenService->ubahKuota($id, $request->validated('kuota_maks'), $request->user());

        return response()->json([
            'data' => new DosenResource($dosen),
            'message' => 'Kuota dosen diperbarui.',
        ]);
    }
}
