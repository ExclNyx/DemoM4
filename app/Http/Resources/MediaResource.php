<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'type' => $this->type,
            'genre' => $this->genre,
            'description' => $this->description,
            'release_year' => $this->release_year,
            'cover_url' => $this->cover_url,

            // Hanya muncul kalau relasi sudah di-load (with / load)
            'users' => UserResource::collection($this->whenLoaded('users')),
            'users_count' => $this->whenCounted('users'),

            // Hanya muncul saat media diambil lewat koleksi pengguna
            'added_to_collection_at' => $this->whenPivotLoaded('media_user', function () {
                return $this->pivot->created_at;
            }),

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
