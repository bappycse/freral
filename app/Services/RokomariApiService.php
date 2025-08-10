<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Psr\SimpleCache\InvalidArgumentException;

class RokomariApiService
{
    protected $baseUrl;
    protected $apiKey;
    protected $apiSecret;

    public function __construct()
    {
        $this->baseUrl = config('services.rokomari.dev_url');
        $this->apiKey = config('services.rokomari.api_key');
        $this->apiSecret = config('services.rokomari.secret_Key');
    }


    /**
     * @throws InvalidArgumentException
     * @throws ConnectionException
     */
    public function getAccessToken(): string
    {
        if (Cache::has('rokomari_access_token')) {
            return Cache::get('rokomari_access_token');
        }

        return $this->refreshToken();
    }

    /**
     * @throws ConnectionException
     * @throws \Exception
     */
    protected function generateToken(): string
    {
        $response = Http::withHeaders([
            'Accept' => 'application/json',
        ])->post($this->baseUrl . '/auth/business/create-token', [
            'apiKey'    => $this->apiKey,
            'apiSecret' => $this->apiSecret,
        ]);

        if ($response->failed()) {
            throw new \Exception("Failed to generate token from Rokomari: " . $response->body());
        }

        $data = $response->json()['data'];

        Cache::put('rokomari_access_token', $data['accessToken'], now()->addMinutes(50));
        Cache::put('rokomari_refresh_token', $data['refreshToken'], now()->addDays(1));

        return $data['accessToken'];
    }

    /**
     * @throws ConnectionException
     * @throws \Exception
     */
    protected function refreshToken(): string
    {
        $refreshToken = Cache::get('rokomari_refresh_token');

        if (!$refreshToken) {
            $refreshToken = $this->generateToken();
        }

        $response = Http::withHeaders([
            'Accept' => 'application/json',
        ])->post($this->baseUrl . '/auth/business/refresh-token', [
            'apiKey'       => $this->apiKey,
            'refreshToken' => $refreshToken,
        ]);

        if ($response->failed()) {
            return $this->generateToken();
        }

        $data = $response->json()['data'];

        Cache::put('rokomari_access_token', $data['accessToken'], now()->addMinutes(2));
        return $data['accessToken'];
    }


    /**
     * @throws ConnectionException
     * @throws \Exception
     */
    public function updateStockStatus(array $data )
    {
        $response = [];

        if ($data){
            foreach ($data as $item){
                $url = "{$this->baseUrl}/v1/business/products/{$item['sku']}/edit-status";
                $response = Http::withHeaders([
                    'Accept' => 'application/json',
                    'Authorization' => $this->getAccessToken(),
                ])->put($url, [
                    'hasVariation' => false,
                    'status' => 'STOCK_OUT',
                ]);
            }
        }

        if (!$response->successful()) {
            throw new \Exception('Rokomari API error: ' . $response->body());
        }

        return $response->json();
    }
}
