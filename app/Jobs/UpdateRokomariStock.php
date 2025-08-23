<?php

namespace App\Jobs;

use App\Services\RokomariApiService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Psr\SimpleCache\InvalidArgumentException;

class UpdateRokomariStock implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $stockData;
    protected $type;

    /**
     * Create a new job instance.
     */
    public function __construct($type, array $stockData)
    {
        $this->stockData = $stockData;
        $this->type = $type;
    }

    /**
     * Execute the job.
     * @throws ConnectionException
     * @throws InvalidArgumentException
     */
    public function handle(): void
    {
        $rokomariAPI = new RokomariApiService(
            $this->type,
            $this->stockData
        );
        $rokomariAPI->updateStockStatus();
    }
}
