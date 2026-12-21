<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    /** Transformasi model Project menjadi array JSON. */
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'title'         => $this->title,
            'slug'          => $this->slug,
            'description'   => $this->description,
            'category'      => $this->category,
            // tech_stack di database berupa teks "Laravel, Tailwind"; di API dijadikan array.
            'tech_stack'    => $this->tech_stack
                ? array_values(array_filter(array_map('trim', explode(',', $this->tech_stack))))
                : [],
            // thumbnail boleh berupa URL absolut (https://...) atau nama file di public/images/.
            'thumbnail_url' => $this->thumbnail
                ? (preg_match('#^https?://#i', $this->thumbnail) ? $this->thumbnail : asset('images/' . $this->thumbnail))
                : null,
            'demo_url'      => $this->demo_url,
            'repo_url'      => $this->repo_url,
            'is_featured'   => (bool) $this->is_featured,
            // whenLoaded(): hanya ditampilkan bila relasi sudah di-eager load.
            'skills'        => SkillResource::collection($this->whenLoaded('skills')),
        ];
    }
}
