<?php

namespace App\Webhooks\Handlers;

use App\Webhooks\Pipeline\WebhookContext;
use App\Webhooks\Pipeline\WebhookResult;
use App\Models\Notification;
use App\Jobs\SendNotification;
use Illuminate\Support\Str;

class NotificationDispatchHandler extends Handler
{
    public function handle(WebhookContext $context): WebhookResult
    {
        if (!$context->subscriber) {
            return WebhookResult::QUIT;
        }

        foreach ($context->matchedRules as $rule) {
            $status = $rule->action === 'digest' ? 'pending_digest' : 'pending';

            $notification = Notification::create([
                'uuid' => (string) Str::uuid(),
                'project_id' => $context->source->project_id,
                'subscriber_id' => $context->subscriber->id,
                'alert_rule_id' => $rule->id,
                'channel' => $rule->action === 'notify' ? 'email' : 'webhook',
                'subject' => "Alert: {$rule->name}",
                'body' => "A new event has triggered the alert rule: {$rule->name}",
                'payload' => $context->payload,
                'status' => $status,
            ]);

            if ($status === 'pending') {
                SendNotification::dispatch($notification);
            }
        }

        return WebhookResult::CONTINUE;
    }
}