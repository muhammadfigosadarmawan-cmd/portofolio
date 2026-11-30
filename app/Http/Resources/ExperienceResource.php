<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExperienceResource extends JsonResource
{
    /** Transformasi model Experience; `institution` dikirim sebagai `organization`. */
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'type'         => $this->type,
            'title'        => $this->title,
            'organization' => $this->institution,
            'period'       => $this->period,
            'description'  => $this->description,
            // Deskripsi di database dipisah baris baru (bullet); di API dijadikan array.
            'highlights'   => $this->description
                ? array_values(array_filter(array_map('trim', preg_split('/\R/', $this->description))))
                : [],
        ];
    }
}
