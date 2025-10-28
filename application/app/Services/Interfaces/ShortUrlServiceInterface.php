<?php

namespace App\Services\Interfaces;

use App\Models\ShortenedUrl;

interface ShortUrlServiceInterface
{
    /**
     * Create a new shortened URL entry.
     *
     * @param string $originalUrl
     * @param \DateTimeInterface|string|null $expiresAt
     * @return ShortenedUrl
     */
    public function create(string $originalUrl, \DateTimeInterface|string $expiresAt = null): ShortenedUrl;

    /**
     * Increment click counter for a shortened URL.
     *
     * @param ShortenedUrl $url
     * @return void
     */
    public function incrementClick(ShortenedUrl $url): void;
}
