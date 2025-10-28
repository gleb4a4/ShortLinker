<?php

namespace App\Events;

use App\Models\ShortenedUrl;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ShortenedUrlCreated
{
    use Dispatchable, SerializesModels;

    public ShortenedUrl $shortenedUrl;

    public function __construct(ShortenedUrl $shortenedUrl)
    {
        $this->shortenedUrl = $shortenedUrl;
    }
}
