<?php

namespace App\Listeners;

use App\Events\NotificationCreated;
use AlertMetrics\MetricsAggregator;

class RecordMetrics
{
    /**
     * Handle the event.
     *
     * @param  \App\Events\NotificationCreated  $event
     * @return void
     */
    public function handle(NotificationCreated $event)
    {
        app(MetricsAggregator::class)->recordAlert($event->notification->id);
    }
}
