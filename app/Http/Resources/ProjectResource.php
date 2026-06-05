<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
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
            'name' => $this->name,
            'description' => $this->description,

            'subscribers' =>
                SubscriberResource::collection(
                    $this->whenLoaded('subscribers')
                ),

            'alert_rules' =>
                AlertRuleResource::collection(
                    $this->whenLoaded('alertRules')
                ),

            'notifications' =>
                NotificationResource::collection(
                    $this->whenLoaded('notifications')
                ),

            'webhook_sources' =>
                WebhookSourceResource::collection(
                    $this->whenLoaded('webhookSources')
                ),
        ];
    }
}
