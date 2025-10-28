<?php
namespace App\Repositories\Implementation;
use App\Repositories\Interfaces\ShortUrlRepositoryInterface;
use App\Models\ShortenedUrl;
use App\DTO\ShortUrl\CreateDTO;
class ShortUrlRepository implements ShortUrlRepositoryInterface
{

    public function create(CreateDTO $shortCodeCreateDTO): ShortenedUrl
    {
        return ShortenedUrl::query()
            ->create($shortCodeCreateDTO->toArray());
    }

    public function findByShortCode(string $shortCode): ?ShortenedUrl
    {
        return ShortenedUrl::query()
            ->where('short_code', $shortCode)
            ->firstOrFail();
    }
}
