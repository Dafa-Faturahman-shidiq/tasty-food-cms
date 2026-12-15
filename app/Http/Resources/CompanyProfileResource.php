<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompanyProfileResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'about_text' => $this->about_text,
            'vision' => $this->vision,
            'mission' => $this->mission,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'maps_url' => $this->maps_url,
            'facebook_url' => $this->facebook_url,
            'twitter_url' => $this->twitter_url,
            'updated_at' => $this->updated_at,
        ];
    }
}