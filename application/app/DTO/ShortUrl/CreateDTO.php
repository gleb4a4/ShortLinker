<?php
namespace App\DTO\ShortUrl;
use Illuminate\Contracts\Support\Arrayable;

class CreateDTO implements Arrayable
{
    public function __construct(
        public string $original_url,
        public string $short_code,
        public ?string $expires_at = null,
    ) {}

    public function toArray(): array
    {
        return get_object_vars($this);
    }
}
