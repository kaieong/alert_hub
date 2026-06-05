<?php

namespace App\Listeners;

use App\Events\NotificationCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class CheckEscalation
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
        $notification = $event->notification;
        $subscriber = $notification->subscriber;

        if ($subscriber) {

            $threshold = 5;

            if ($subscriber->notification_count > $threshold) {
                $notification->update([
                    'status' => 'escalated'
                ]);
            }
        }
    }
}
