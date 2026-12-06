<?php

namespace App\Http\Controllers;

use App\Http\Resources\DosenResource;
use App\Models\Dosen;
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
}
