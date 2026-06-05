<?php

namespace App\Webhooks\Pipeline;

use App\Webhooks\Handlers\Handler;

class WebhookPipeline
{
    protected array $handlers = [];

    public function addHandler(Handler $handler): self
    {
        $this->handlers[] = $handler;
        return $this;
    }

    public function run(WebhookContext $context): void
    {
        foreach ($this->handlers as $handler) {
            $result = $handler->handle($context);

            if ($result === WebhookResult::QUIT) {
                return;
            }

            if ($result === WebhookResult::SKIP_TO_DISPATCH) {
                // Find the dispatch handler and run it
                foreach ($this->handlers as $h) {
                    if ($h instanceof \App\Webhooks\Handlers\NotificationDispatchHandler) {
                        $h->handle($context);
                        return;
                    }
                }
                return;
            }
        }
    }
}
