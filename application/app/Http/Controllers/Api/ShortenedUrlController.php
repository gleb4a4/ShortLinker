<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreShortenedUrlRequest;
use App\Http\Resources\ShortenedUrlResource;
use App\Repositories\Interfaces\ShortUrlRepositoryInterface;
use App\Services\Interfaces\ShortUrlServiceInterface;
use Illuminate\Http\JsonResponse;

class ShortenedUrlController extends Controller
{
    public function __construct(
        private readonly ShortUrlServiceInterface $shortUrlService,
        private readonly ShortUrlRepositoryInterface $shortUrlRepository
    ) {}

    public function store(StoreShortenedUrlRequest $request): JsonResponse
    {
        $originalUrl = $request->input('url');
        $expiresAt = $request->input('expires_at');

        $shortenedUrl = $this->shortUrlService->create($originalUrl, $expiresAt);

        return ShortenedUrlResource::make($shortenedUrl)
            ->response()
            ->setStatusCode(201);
    }

    public function show(string $code)
    {
        $url = $this->shortUrlRepository->findByShortCode($code);

        if ($url->isExpired()) {
            abort(410, 'Посилання більше неактивне, сгенеруйте нове!');
        }

        $this->shortUrlService->incrementClick($url);

        return redirect($url->original_url);
    }

    public function stats(string $code): ShortenedUrlResource
    {
        $url = $this->shortUrlRepository->findByShortCode($code);

        return ShortenedUrlResource::make($url);
    }
}
