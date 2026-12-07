<?php

namespace App\Http\Controllers;

use App\Http\Resources\LogAktivitasResource;
use App\Services\LogAktivitasService;
use Illuminate\Http\JsonResponse;

class LogController extends Controller
{
    public function index(LogAktivitasService $logAktivitasService): JsonResponse
    {
        return response()->json([
            'data' => LogAktivitasResource::collection($logAktivitasService->terbaru()),
            'message' => 'Log aktivitas.',
        ]);
    }
}
