<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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

            'name' => $this->name,
            'phone' => $this->phone,

            'role' => $this->role->value,

            'is_admin' => $this->isAdmin(),
            'is_super_admin' => $this->isSuperAdmin(),
            'is_lawyer' => $this->isLawyer(),
            'is_user' => $this->isUser(),

            'profile' => ProfileResource::make(
                $this->whenLoaded('profile')
            ),

            'posts_count' => $this->whenCounted('posts'),
            'questions_count' => $this->whenCounted('questions'),

            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
