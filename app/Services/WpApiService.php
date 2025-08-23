<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WpApiService
{
    protected $baseUrl;
    protected $apiKey;
    protected $apiSecret;

    public function __construct()
    {
        $this->baseUrl = config('services.wp.production_url');
        $this->apiKey = config('services.wp.api_key');
        $this->apiSecret = config('services.wp.secret_Key');
    }

    /**
     * @throws ConnectionException
     * @throws \Exception
     */
    public function updateProductStock(array $data)
    {
        if ($data){
            foreach ($data as $item)
            {
                $response = Http::withHeaders([
                    'Accept' => 'application/json',
                    'X-API-KEY' =>  $this->apiSecret
                ])->post($this->baseUrl . '/wp-json/awsds/v3/update-stock', $item);

                $body = $response->json();
                $message = $body['message'] ?? 'No message returned';

                if ($response->failed()) {
                    Log::warning("WP API Response for SKU:" .  $message);
                    return $body;
                }

                Log::info("WP API Response for SKU:" .  $message);
            }
        }
    }

    public function updateProduct(array $data)
    {
        if ($data){
            foreach ($data as $item)
            {
                $response = Http::withHeaders([
                    'Accept' => 'application/json',
                    'X-API-KEY' =>  $this->apiSecret
                ])->post($this->baseUrl . '/wp-json/awsds/v3/update-product', $item);

                $body = $response->json();
                $message = $body['message'] ?? 'No message returned';

                if ($response->failed()) {
                    Log::warning("WP API Update Product:" .  $message);
                    return $body;
                }

                Log::info("WP API Update Product:" .  $message);
            }
        }
    }
}
