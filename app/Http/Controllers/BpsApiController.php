<?php

namespace App\Http\Controllers;

use App\Services\BpsApiException;
use App\Services\BpsApiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BpsApiController extends Controller
{
    public function __construct(private BpsApiService $bpsApi)
    {
    }

    public function dataExim(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'sumber' => ['sometimes', 'integer', 'in:1,2'],
            'periode' => ['sometimes', 'integer', 'min:1', 'max:999'],
            'kodehs' => ['sometimes', 'string', 'max:200', 'regex:/^[0-9]{2,8}(;[0-9]{2,8})*$/'],
            'jenishs' => ['sometimes', 'integer', 'in:1,2'],
            'tahun' => ['sometimes', 'integer', 'between:1900,2100'],
        ]);

        return $this->respond(fn () => $this->bpsApi->getDataExim(
            (int) ($filters['sumber'] ?? 1),
            (int) ($filters['periode'] ?? 2),
            $filters['kodehs'] ?? '03;04',
            (int) ($filters['jenishs'] ?? 1),
            (int) ($filters['tahun'] ?? 2019)
        ));
    }

    private function respond(callable $request): JsonResponse
    {
        try {
            return response()->json($request());
        } catch (BpsApiException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], $exception->getCode());
        }
    }
}
