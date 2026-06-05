<?php

namespace App\Webhooks\Handlers;

use App\Webhooks\Pipeline\WebhookContext;
use App\Webhooks\Pipeline\WebhookResult;
use Illuminate\Support\Facades\Log;

class ValidationHandler extends Handler
{
    public function handle(WebhookContext $context): WebhookResult
    {
        $sourceType = $context->source;
        $data = $context->data;

        $isValid = match ($sourceType) {
            'github' => isset($data['repository']) && isset($data['sender']),
            'stripe' => isset($data['id']) && (isset($data['customer']) || isset($data['type'])),
            'monitoring' => isset($data['alert_id']) && isset($data['severity']),
            default => !empty($data),
        };

        if (!$isValid) {
            Log::warning("Invalid data for source type: {$sourceType}", [
                'source_id' => $context->source->id,
                'data' => $data
            ]);
            return WebhookResult::QUIT;
        }

        return WebhookResult::CONTINUE;
    }
}