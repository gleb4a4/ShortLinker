<?php

namespace App\Repositories\Interfaces;

use App\DTO\ShortUrl\CreateDTO;
use App\Models\ShortenedUrl;

interface ShortUrlRepositoryInterface
{
    public function create(CreateDTO $shortCodeCreateDTO): ShortenedUrl;
    public function findByShortCode(string $shortCode): ?ShortenedUrl;
}
