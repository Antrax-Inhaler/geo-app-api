<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SearchHistoryResource extends JsonResource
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
            'user_id' => $this->user_id,
            'ip_address' => $this->ip_address,
            'city' => $this->city,
            'region' => $this->region,
            'country' => $this->country,
            'loc' => $this->loc,
            'postal' => $this->postal,
            'timezone' => $this->timezone,
            'org' => $this->org,
            'raw_data' => $this->raw_data,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}