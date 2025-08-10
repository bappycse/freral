<?php

namespace App\Jobs;

use App\Services\RokomariApiService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class UpdateRokomariStock implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $stockData;

    /**
     * Create a new job instance.
     */
    public function __construct(array $stockData)
    {
        $this->stockData = $stockData;
    }

    /**
     * Execute the job.
     * @throws ConnectionException
     */
    public function handle(): void
    {
        $rokomariAPI = new RokomariApiService();
        $rokomariAPI->updateStockStatus($this->stockData);
    }
}
