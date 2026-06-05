<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
     public function toArray($request)
    {
        return [
            'id' => $this->id,

            'uuid' => $this->uuid,

            'channel' => $this->channel,

            'subject' => $this->subject,

            'body' => $this->body,

            'payload' => $this->payload,

            'status' => $this->status,

            'sent_at' => optional(
                $this->sent_at
            )->toISOString(),

            'created_at' => $this->created_at->toISOString(),

            'subscriber' => new SubscriberResource(
                $this->whenLoaded('subscriber')
            ),

            'alert_rule' => new AlertRuleResource(
                $this->whenLoaded('alertRule')
            ),

            'project' => new ProjectResource(
                $this->whenLoaded('project')
            ),
        ];
    }
}
