<?php

namespace App\Webhooks\Handlers;

use App\Webhooks\Pipeline\WebhookContext;
use App\Webhooks\Pipeline\WebhookResult;
use AlertMetrics\SubscriberResolver;

class SubscriberMatchHandler extends Handler
{
    public function handle(WebhookContext $context): WebhookResult
    {
        $resolver = app(SubscriberResolver::class);
        $subscriber = $resolver->resolve($context->source->project_id, $context->payload);

        if ($subscriber) {
            $context->subscriber = $subscriber;
        }

        return WebhookResult::CONTINUE;
    }
}