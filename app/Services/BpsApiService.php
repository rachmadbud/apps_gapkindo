<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class BpsApiService
{
    public function getDataExim(
        int $source,
        int $period,
        string $hsCodes,
        int $hsType,
        int $year
    ): array {
        $apiKey = config('services.bps.api_key');

        if (!is_string($apiKey) || trim($apiKey) === '') {
            throw new BpsApiException('API key BPS belum dikonfigurasi di server.', 503);
        }

        $baseUrl = rtrim((string) config('services.bps.base_url'), '/');
        $url = $baseUrl
            . "/dataexim/sumber/{$source}/periode/{$period}/kodehs/{$hsCodes}"
            . "/jenishs/{$hsType}/tahun/{$year}/key/" . rawurlencode($apiKey);

        try {
            $response = Http::acceptJson()
                ->timeout(30)
                ->get($url);
        } catch (ConnectionException $exception) {
            throw new BpsApiException('Tidak dapat terhubung ke WebAPI BPS.', 502, $exception);
        }

        if (!$response->successful()) {
            throw new BpsApiException(
                'WebAPI BPS mengembalikan HTTP ' . $response->status() . '.',
                502
            );
        }

        $data = $response->json();
        if (!is_array($data)) {
            throw new BpsApiException('WebAPI BPS mengembalikan respons JSON yang tidak valid.', 502);
        }

        return $data;
    }
}
