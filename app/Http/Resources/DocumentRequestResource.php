<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\DocumentRequest
 */
class DocumentRequestResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'person_name' => $this->person_name,
            'company_name' => $this->company_name,
            'email' => $this->email,
            'created_at' => $this->created_at,
        ];
    }
}
