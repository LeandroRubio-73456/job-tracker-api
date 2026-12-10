<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JobApplicationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'company' => $this->company,
            'position' => $this->position,
            'source_url' => $this->source_url,
            'status' => $this->status,
            'applied_at' => $this->applied_at?->toDateString(),
            'deadline_at' => $this->deadline_at?->toDateString(),
            'interview_at' => $this->interview_at?->toDateString(),
            'interview_time' => $this->interview_time ? substr((string) $this->interview_time, 0, 5) : null,
            'responded_at' => $this->responded_at?->toDateString(),
            'notes' => $this->notes,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
