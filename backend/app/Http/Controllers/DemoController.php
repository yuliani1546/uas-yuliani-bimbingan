<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Artisan;
use RuntimeException;

class DemoController extends Controller
{
    public function reset(): JsonResponse
    {
        abort_if(app()->environment('production'), 404);

        $kodeKeluar = Artisan::call('migrate:fresh', [
            '--seed' => true,
            '--force' => true,
        ]);

        if ($kodeKeluar !== 0) {
            throw new RuntimeException('Reset data demo gagal.');
        }

        return response()->json([
            'data' => null,
            'message' => 'Data demo direset.',
        ]);
    }
}
