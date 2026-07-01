<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class NotifyWalletUpdateJob implements ShouldQueue
{
    use Queueable, Dispatchable, InteractsWithQueue, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        private int $userId,
        private string $message
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info("QUEUE: Sending notification to user {$this->userId}: {$this->message}");

        sleep(2);
    }
}
