<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CertificateResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'issuing_organization' => $this->issuing_organization,
            'issue_date' => $this->issue_date,
            'credential_url' => $this->credential_url,
            'image_path' => $this->image_path,
        ];
    }

    public function with(Request $request): array
    {
        return [
            'success' => true,
            'message' => 'Certificate(s) fetched successfully',
        ];
    }
}
