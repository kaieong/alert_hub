<?php

namespace App\Webhooks\Handlers;

use App\Webhooks\Pipeline\WebhookContext;
use App\Webhooks\Pipeline\WebhookResult;
use App\Models\AlertRule;

class RuleEvaluationHandler extends Handler
{
    public function handle(WebhookContext $context): WebhookResult
    {
        $source = $context->source;
        $data = $context->data;
        $eventType = $context->eventType;
        $sourceType = $context->payload['source'] ?? 'unknown';
       
        $rules = AlertRule::withoutGlobalScopes()
            ->where('project_id', $source->project_id)
            ->where('is_active', true)
            ->where('source_type', $sourceType)
            ->where(function($q) use ($eventType) {
                $q->where('event_type', $eventType)
                  ->orWhere('event_type', '*');
            })
            ->get();
        $matchedRules = $rules->filter(function($rule) use ($data, $sourceType) {
            return $this->evaluateConditions($sourceType, $rule->conditions, $data);
        });
        
        if ($matchedRules->isEmpty()) {
            return WebhookResult::QUIT;
        }

        $context->matchedRules = $matchedRules->all();

        return WebhookResult::CONTINUE;
    }

    protected function evaluateConditions(string $sourceType, ?array $conditions, array $data): bool
    {
        if (empty($conditions)) {
            return true;
        }

        foreach ($conditions as $key => $value) {
            $path = $key;

            if ($sourceType === 'github' && $key === 'full_name') {
                $path = 'repository.full_name';
            } elseif ($sourceType === 'stripe' && $key === 'code') {
                $path = 'last_payment_error.code';
            } elseif ($sourceType === 'monitoring' && $key === 'severity') {
                $path = 'severity';
            }

            $actualValue = data_get($data, $path);
            
            if ($actualValue != $value) {
                return false;
            }
        }

        return true;
    }
}