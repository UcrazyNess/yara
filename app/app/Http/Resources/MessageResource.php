<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MessageResource extends JsonResource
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

            'body' => $this->body,

            'owner' => $this->owner->value,

            'question_id' => $this->question_id,
            'parent_id' => $this->parent_id,

            'writer' => $this->whenLoaded('writer', function () {
                return [
                    'id' => $this->writer->id,
                    'name' => $this->writer->name,
                    'role' => $this->writer->role->value,
                ];
            }),

            'parent' => new MessageResource(
                $this->whenLoaded('parent')
            ),

            'replies' => MessageResource::collection(
                $this->whenLoaded('replies')
            ),

            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
