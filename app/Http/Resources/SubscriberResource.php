<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use AlertMetrics\EngagementScorer;

class SubscriberResource extends JsonResource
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

            'email' => $this->email,

            'external_id' => $this->external_id,

            'name' => $this->name,

            'notification_count' => $this->notification_count,

            'last_notified_at' => optional(
                $this->last_notified_at
            )->toISOString(),

            'engagement_score' => app(EngagementScorer::class)->calculateScore($this->id),

            'metadata' => $this->metadata,

            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),

            'project' => new ProjectResource(
                $this->whenLoaded('project')
            ),
        ];
    }
}
