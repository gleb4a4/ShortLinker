<?php

namespace App\Listeners;

use App\Events\ShortenedUrlCreated;
use App\Services\Interfaces\ShortUrlServiceInterface;
use Illuminate\Support\Facades\Log;

readonly class ShortenedUrlCreatedListener
{
    public function __construct(
        private ShortUrlServiceInterface $shortUrlService
    )
    {}

    public function handle(ShortenedUrlCreated $event): void
    {
        $shortenedUrlModel = $event->shortenedUrl;
        $this->shortUrlService->incrementClick($shortenedUrlModel);

        Log::info('short_url_created', [
            'id' => $shortenedUrlModel->id,
            'short_code' => $shortenedUrlModel->short_code,
            'original_url' => $shortenedUrlModel->original_url,
            'expires_at' => optional($shortenedUrlModel->expires_at)->toISOString(),
            'created_at' => optional($shortenedUrlModel->created_at)->toISOString(),
        ]);
    }
}
