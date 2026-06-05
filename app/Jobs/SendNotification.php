<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

use App\Models\Notification;

use Illuminate\Support\Facades\Log;

class SendNotification implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $notification;

    /**
     * The number of times the job may be attempted.
     *
     * @var int
     */
    public $tries = 5;

    /**
     * The number of seconds to wait before retrying the job.
     *
     * @var int
     */
    public $backoff = [30, 60, 120, 240, 480];

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Notification $notification)
    {
        $this->notification = $notification;
    }

    /**
     * The unique ID of the job.
     *
     * @return string
     */
    public function uniqueId()
    {
        return $this->notification->uuid;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        // Simulate delivery logic (Email, Webhook, etc.)
        // In a real app, this would call a mailer or an HTTP client
        Log::info("Sending notification {$this->notification->uuid} via {$this->notification->channel}");

        // If delivery fails, throw an exception to trigger retry
        // throw new \Exception("Delivery failed");

        $this->notification->update(['status' => 'sent', 'sent_at' => now()]);
    }

    /**
     * Handle a job failure.
     *
     * @param  \Throwable  $exception
     * @return void
     */
    public function failed(\Throwable $exception)
    {
        $this->notification->update(['status' => 'failed']);

        Log::error("SendNotification failed for notification {$this->notification->uuid}: " . $exception->getMessage(), [
            'exception' => $exception
        ]);
    }
}
