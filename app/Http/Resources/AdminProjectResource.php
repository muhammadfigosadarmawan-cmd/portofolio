<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Bentuk data proyek untuk panel admin: memakai nilai MENTAH kolom database
 * (tech_stack berupa teks, thumbnail berupa nama file/URL) agar form edit bisa diisi apa adanya.
 */
class AdminProjectResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'title'       => $this->title,
            'slug'        => $this->slug,
            'description' => $this->description,
            'category'    => $this->category,
            'tech_stack'  => $this->tech_stack,
            'thumbnail'   => $this->thumbnail,
            'demo_url'    => $this->demo_url,
            'repo_url'    => $this->repo_url,
            'is_featured' => (bool) $this->is_featured,
            'skill_ids'   => $this->relationLoaded('skills') ? $this->skills->pluck('id')->values() : [],
            'skills'      => $this->relationLoaded('skills') ? $this->skills->pluck('name')->values() : [],
            'created_at'  => $this->created_at?->toIso8601String(),
        ];
    }
}
