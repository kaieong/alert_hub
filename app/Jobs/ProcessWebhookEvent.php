<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

use App\Models\WebhookSource;

use App\Webhooks\Pipeline\WebhookPipeline;
use App\Webhooks\Pipeline\WebhookContext;
use App\Webhooks\Handlers\DeduplicationHandler;
use App\Webhooks\Handlers\ValidationHandler;
use App\Webhooks\Handlers\SubscriberMatchHandler;
use App\Webhooks\Handlers\RuleEvaluationHandler;
use App\Webhooks\Handlers\NotificationDispatchHandler;

use Illuminate\Support\Facades\Log;

class ProcessWebhookEvent implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $source;
    public $payload;
    public $headers;

    /**
     * The number of times the job may be attempted.
     *
     * @var int
     */
    public $tries = 3;

    /**
     * The number of seconds to wait before retrying the job.
     *
     * @var int
     */
    public $backoff = [10, 30, 60];

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(WebhookSource $source, array $payload, array $headers = [])
    {
        $this->source = $source;
        $this->payload = $payload;
        $this->headers = $headers;
    }

    /**
     * The unique ID of the job.
     *
     * @return string
     */
    public function uniqueId()
    {
        return $this->source->id . md5(json_encode($this->payload));
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $context = new WebhookContext($this->source, $this->payload, $this->headers);
        
        $pipeline = (new WebhookPipeline())
            ->addHandler(new DeduplicationHandler())
            ->addHandler(new ValidationHandler())
            ->addHandler(new SubscriberMatchHandler())
            ->addHandler(new RuleEvaluationHandler())
            ->addHandler(new NotificationDispatchHandler());

        $pipeline->run($context);
    }

    /**
     * Handle a job failure.
     *
     * @param  \Throwable  $exception
     * @return void
     */
    public function failed(\Throwable $exception)
    {
        Log::error("ProcessWebhookEvent failed for source {$this->source->id}: " . $exception->getMessage(), [
            'payload' => $this->payload,
            'exception' => $exception
        ]);
    }
}
