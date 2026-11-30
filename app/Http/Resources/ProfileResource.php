<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProfileResource extends JsonResource
{
    /**
     * Kolom tabel profiles (full_name, headline, photo, ...) dipetakan ke nama field API.
     * created_at / updated_at sengaja tidak ikut dikirim.
     */
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'name'          => $this->full_name,
            'title'         => $this->headline,
            'bio'           => $this->bio,
            'email'         => $this->email,
            'avatar_url'    => $this->photo ? asset('images/' . $this->photo) : null,
            'cv_url'        => $this->cv_file ? asset($this->cv_file) : null,
            'github_url'    => $this->github,
            'linkedin_url'  => $this->linkedin,
            'instagram_url' => $this->instagram,
        ];
    }
}
