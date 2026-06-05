<?php

namespace App\Webhooks\Pipeline;

enum WebhookResult
{
    case CONTINUE;
    case QUIT;
    case SKIP_TO_DISPATCH;
}
