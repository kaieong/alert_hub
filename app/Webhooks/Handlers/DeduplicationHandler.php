<?php

namespace App\Webhooks\Handlers;

use App\Webhooks\Pipeline\WebhookContext;
use App\Webhooks\Pipeline\WebhookResult;
use Illuminate\Support\Facades\Cache;

class DeduplicationHandler extends Handler
{
    public function handle(WebhookContext $context): WebhookResult
    {
        $hash = md5(json_encode([
            'event_type' => $context->event_type ?? null,
            'data' => $context->data
        ]));

        $cacheKey = "webhook_dup_{$hash}";

        if (Cache::has($cacheKey)) {
            return WebhookResult::QUIT;
        }

        Cache::put($cacheKey, true, now()->addMinutes(1));
        
        return WebhookResult::CONTINUE;
    }
}