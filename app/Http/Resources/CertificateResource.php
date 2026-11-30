<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CertificateResource extends JsonResource
{
    /** Transformasi model Certificate; kolom `name` dikirim sebagai `title`. */
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'title'          => $this->name,
            'issuer'         => $this->issuer,
            'year'           => $this->year ? (int) $this->year : null,
            'credential_url' => $this->credential_url,
        ];
    }
}
