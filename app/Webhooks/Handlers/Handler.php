<?php

namespace App\Webhooks\Handlers;

use App\Webhooks\Pipeline\WebhookContext;
use App\Webhooks\Pipeline\WebhookResult;

abstract class Handler
{
    abstract public function handle(WebhookContext $context): WebhookResult;
}
