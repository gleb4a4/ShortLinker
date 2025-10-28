<?php

namespace App\Services\Implementation;

use App\DTO\ShortUrl\CreateDTO;
use App\Events\ShortenedUrlCreated;
use App\Models\ShortenedUrl;
use App\Repositories\Interfaces\ShortUrlRepositoryInterface;
use App\Services\Interfaces\ShortUrlServiceInterface;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

readonly class ShortUrlService implements ShortUrlServiceInterface
{
    public function __construct(
        private ShortUrlRepositoryInterface $shortUrlRepository,
    ) {}

    /**
     * @throws Throwable
     */
    public function create(string $originalUrl, \DateTimeInterface|string $expiresAt = null): ShortenedUrl
    {
        $shortCode = $this->generateUniqueCode();

        $expires = $expiresAt;
        if (is_string($expiresAt)) {
            $expires = Carbon::parse($expiresAt);
        }
        try {
            DB::beginTransaction();
                $shortenedUrl = $this->shortUrlRepository->create(
                    new CreateDTO(
                        $originalUrl,
                        $shortCode,
                        $expires,
                    )
                );
            DB::commit();
        } catch (Throwable $e) {
            DB::rollBack();
            Log::error('ShortUrlService::create', [
                'original_url' => $originalUrl,
                'short_code' => $shortCode,
                'expires_at' => $expires,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            throw new Exception('Упс... Щось пішло не так, спробуйте ще раз.', 500);
        }

        event(new ShortenedUrlCreated($shortenedUrl)); // в продакшен середовищі, івент був би надісланий до черги.

        return $shortenedUrl;
    }

    public function incrementClick(ShortenedUrl $url): void
    {
        $url->incrementClick();
    }

    protected function generateUniqueCode(int $length = 8): string
    {
        return substr(Str::uuid()->toString(), 0, $length);
    }
}
