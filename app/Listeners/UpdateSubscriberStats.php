<?php

namespace App\Listeners;

use App\Events\NotificationCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class UpdateSubscriberStats
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  \App\Events\NotificationCreated  $event
     * @return void
     */
    public function handle(NotificationCreated $event)
    {
        $subscriber = $event->notification->subscriber;

        if ($subscriber) {
            $subscriber->increment('notification_count');
            $subscriber->update([
                'last_notified_at' => now()
            ]);
        }
    }
}
