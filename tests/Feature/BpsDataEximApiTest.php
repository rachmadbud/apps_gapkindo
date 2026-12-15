<?php

namespace Tests\Feature;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BpsDataEximApiTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.bps.base_url' => 'https://webapi.bps.go.id/v1/api',
            'services.bps.api_key' => 'test-bps-key',
        ]);
    }

    public function test_it_proxies_the_default_dataexim_request_without_exposing_the_key(): void
    {
        Http::fake([
            '*' => Http::response([
                'status' => 'OK',
                'data' => [['kodehs' => '03', 'value' => 123]],
            ]),
        ]);

        $this->getJson('/api/bps/dataexim')
            ->assertOk()
            ->assertJsonPath('data.0.kodehs', '03')
            ->assertDontSee('test-bps-key');

        Http::assertSent(function (Request $request): bool {
            return $request->url() === 'https://webapi.bps.go.id/v1/api'
                . '/dataexim/sumber/1/periode/2/kodehs/03;04/jenishs/1/tahun/2019/key/test-bps-key';
        });
    }

    public function test_it_passes_custom_dataexim_parameters(): void
    {
        Http::fake([
            '*' => Http::response(['status' => 'OK', 'data' => []]),
        ]);

        $this->getJson('/api/bps/dataexim?sumber=2&periode=3&kodehs=40011011&jenishs=2&tahun=2024')
            ->assertOk();

        Http::assertSent(function (Request $request): bool {
            return str_ends_with(
                parse_url($request->url(), PHP_URL_PATH),
                '/dataexim/sumber/2/periode/3/kodehs/40011011/jenishs/2/tahun/2024/key/test-bps-key'
            );
        });
    }

    public function test_it_validates_hs_codes_before_calling_bps(): void
    {
        Http::fake();

        $this->getJson('/api/bps/dataexim?kodehs=03%3Binvalid')
            ->assertStatus(422);

        Http::assertNothingSent();
    }

    public function test_it_returns_a_configuration_error_when_the_api_key_is_missing(): void
    {
        config(['services.bps.api_key' => null]);
        Http::fake();

        $this->getJson('/api/bps/dataexim')
            ->assertStatus(503)
            ->assertJsonPath('message', 'API key BPS belum dikonfigurasi di server.');

        Http::assertNothingSent();
    }
}
