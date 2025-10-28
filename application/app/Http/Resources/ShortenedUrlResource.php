<?php

namespace App\Http\Resources;

use App\Models\ShortenedUrl;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/* @mixin ShortenedUrl */
class ShortenedUrlResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'original_url' => $this->original_url,
            'short_url' => url('/s/' . $this->short_code),
            'stats_url' => url('/stats/' . $this->short_code),
            'click_count' => $this->click_count,
            'expires_at' => $this->expires_at?->toISOString(),
            'created_at' => $this->created_at->toISOString(),
        ];
    }
}
