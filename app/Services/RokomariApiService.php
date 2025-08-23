<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Psr\SimpleCache\InvalidArgumentException;

class RokomariApiService
{
    protected $baseUrl;
    protected $apiKey;
    protected $apiSecret;
    /**
     * @var mixed
     */
    private $stockData;
    /**
     * @var mixed
     */
    private $type;

    public function __construct($type, $stockData)
    {
        $this->type = $type;
        $this->stockData = $stockData;
        $this->baseUrl = config('services.rokomari.production_url');
        $this->apiKey = config('services.rokomari.api_key');
        $this->apiSecret = config('services.rokomari.secret_Key');
    }


    /**
     * @throws InvalidArgumentException
     * @throws ConnectionException
     */
    public function getAccessToken(): string
    {
        Log::info('Rokomari Config Values:', [$this->baseUrl]);
        Log::info('Rokomari Config Values:', [
            'baseUrl' => $this->baseUrl,
            'apiKey' => $this->apiKey,
            'apiSecret' => $this->apiSecret,
        ]);

        if (Cache::has('rokomari_access_token')) {
            return Cache::get('rokomari_access_token');
        }

        return $this->refreshToken();
    }

    /**
     * @throws ConnectionException
     * @throws \Exception
     */
    protected function generateToken(): ?string
    {
        $response = Http::withHeaders([
            'Accept'        => 'application/json, text/plain, */*',
            'User-Agent'    => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/116.0 Safari/537.36',
            'Referer'       => 'https://www.rokomari.com/',
            'Origin'        => 'https://www.rokomari.com',
        ])->post($this->baseUrl . '/auth/business/create-token', [
            'apiKey'    => $this->apiKey,
            'apiSecret' => $this->apiSecret,
        ]);

        Log::info('Rokomari Config Values: create token', [$response]);
        if ($response->failed()) {
            $message = "Failed to generate token from Rokomari: " . $response->body();
            Log::error($message, [
                'url' => $this->baseUrl,
                'headers' => $response->headers(),
                'status' => $response->status(),
            ]);

            return null;
        }

        $data = $response->json()['data'] ?? null;

        if (!$data || !isset($data['accessToken'])) {
            Log::error("Rokomari response missing accessToken", [
                'response' => $response->json(),
            ]);
            return null;
        }

        Cache::put('rokomari_access_token', $data['accessToken'], now()->addDays(7));
        Cache::put('rokomari_refresh_token', $data['refreshToken'], now()->addDays(7));

        return $data['accessToken'];
    }

    /**
     * @throws ConnectionException
     * @throws \Exception
     */
    protected function refreshToken(): string
    {
        Log::info('Rokomari Config Values:', [$this->baseUrl]);
        $refreshToken = Cache::get('rokomari_refresh_token');

        if (!$refreshToken) {
            $refreshToken = $this->generateToken();
        }

        $response = Http::withHeaders([
            'Accept'        => 'application/json, text/plain, */*',
            'User-Agent'    => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/116.0 Safari/537.36',
            'Referer'       => 'https://www.rokomari.com/',
            'Origin'        => 'https://www.rokomari.com',
        ])->post($this->baseUrl . '/auth/business/refresh-token', [
            'apiKey'       => $this->apiKey,
            'refreshToken' => $refreshToken,
        ]);

        Log::info('Rokomari Config Values: refresh token', [$response]);

        if ($response->failed()) {
            return $this->generateToken();
        }

        $data = $response->json()['data'];

        Cache::put('rokomari_access_token', $data['accessToken'], now()->addDays(7));
        return $data['accessToken'];
    }


    /**
     * @throws ConnectionException
     * @throws \Exception
     * @throws InvalidArgumentException
     */
    public function updateStockStatus()
    {
        $response = [];

        $payloadMap = [
            'purchase' => [
                'hasVariation' => true,
                'status'       => 'AVAILABLE',
            ],
            'return' => [
                'hasVariation' => true,
                'status'       => 'AVAILABLE',
            ],
            'cancel' => [
                'hasVariation' => true,
                'status'       => 'AVAILABLE',
            ],
            'sales' => [
                'hasVariation' => false,
                'status'       => 'STOCK_OUT',
            ],
            'transfer' => [
                'hasVariation' => false,
                'status'       => 'STOCK_OUT',
            ],
            'return_transfer' => [
                'hasVariation' => true,
                'status'       => 'AVAILABLE',
            ],
        ];

        $payload = $payloadMap[$this->type] ?? [
            'hasVariation' => false,
            'status'       => 'UNKNOWN',
        ];

        if ($this->stockData) {
            Log::info('Rokomari Config Values:', [$this->baseUrl]);
            foreach ($this->stockData as $item){
                $url = "{$this->baseUrl}/v1/business/products/{$item['sku']}/edit-status";
                Log::info('Rokomari Config Values:', [$url]);
                $response = Http::withHeaders([
                    'Accept'        => 'application/json, text/plain, */*',
                    'User-Agent'    => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/116.0 Safari/537.36',
                    'Referer'       => 'https://www.rokomari.com/',
                    'Origin'        => 'https://www.rokomari.com',
                    'Authorization' => $this->generateToken(),
                ])->put($url, $payload);

                $body = $response->json();
                $message = $body['message'] ?? 'No message returned';

                Log::info("Rokomari API Response for SKU {$item['sku']}: {$message}");

                // Handle invalid token: clear cache, refresh token, retry once
                if (isset($body['message']) && $body['message'] === 'Invalid authorization token') {
                    Cache::forget('rokomari_access_token');
                    $this->getAccessToken();

                    $response = Http::withHeaders([
                        'Accept'        => 'application/json, text/plain, */*',
                        'User-Agent'    => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/116.0 Safari/537.36',
                        'Referer'       => 'https://www.rokomari.com/',
                        'Origin'        => 'https://www.rokomari.com',
                        'Authorization' => $this->generateToken(),
                    ])->put($url, $payload);

                    $retryBody = $response->json();
                    Log::warning("Rokomari API Retried for SKU {$item['sku']}: " . ($retryBody['message'] ?? 'No message'));
                }

                if (isset($body['message']) && $body['message'] === 'No such product found.') {
                    Log::info("Rokomari API Response for SKU {$item['sku']}: {$message}");
                }

            }
        }

        return $response->json();
    }

    public function getRokomariToken()
    {
        $url = "https://www.rokomari.com/api/auth/business/create-token";

        $payload = json_encode([
            "apiKey"    => $this->apiKey,
            "apiSecret" => $this->apiSecret,
        ]);

        $ch = curl_init($url);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Accept: application/json',
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            \Log::error('cURL error: ' . curl_error($ch));
            curl_close($ch);
            return null;
        }

        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        Log::info('Rokomari API Response', [
            'status' => $httpCode,
            'body'   => $response,
        ]);

        return json_decode($response, true);
    }

}
