<?php

namespace App\Jobs;

use App\Models\ResellerData\ResellerStoresInfo;
use App\Services\ResellerApiService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendResellerApiRequest implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;      // retry count
    public $timeout = 30;   // max seconds per job
    public $endPoint;
    public $payload = [];
    public $domain;
    public $queue;

    public function __construct(string $endPoint, array $payload, $domain)
    {
        $this->endPoint    = $endPoint;
        $this->payload = $payload;
        $this->domain = $domain;
        $this->queue = 'domain_' . $domain;
    }

    public function handle(): void
    {
        $resellers = ResellerStoresInfo::where('is_api_enabled', true)->get();

        if (!$resellers->isEmpty()) {
            foreach ($resellers as $reseller) {
                $service = new ResellerApiService($this->endPoint, $reseller);

                if ($this->endPoint === 'update-stock') {
                    $service->request($this->payload);
                } elseif ($this->endPoint === 'update-product') {
                    $service->request($this->payload);
                } else {
                    Log::warning("Unknown endpoint '{$this->endPoint}' for reseller {$reseller->store_name}");
                }
            }
        }
    }
}
