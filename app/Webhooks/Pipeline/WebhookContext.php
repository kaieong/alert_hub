<?php

namespace App\Webhooks\Pipeline;

use App\Models\WebhookSource;
use App\Models\Subscriber;

class WebhookContext
{
    public array $data;
    public string $eventType;

    public function __construct(
        public WebhookSource $source,
        public array $payload,
        public array $headers = [],
        public ?Subscriber $subscriber = null,
        public array $matchedRules = []
    ) {
        // Support nested payload structure or flat structure
        $this->data = $payload['payload'] ?? $payload;
        $this->eventType = $payload['event_type'] ?? 'unknown';
    }
}
