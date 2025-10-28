<?php

namespace App\Http\Middleware\Meta;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AddResponseMetaMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $start = microtime(true);

        /** @var Response $response */
        $response = $next($request);

        $duration = round((microtime(true) - $start) * 1000, 2);

        if (str_contains($response->headers->get('Content-Type'), 'application/json')) {
            $original = json_decode($response->getContent(), true) ?? [];

            $status = $response->getStatusCode();

            $original['result'] = $status < 400 ? 'ok' : 'fail';

            $original['meta'] = [
                'duration_ms' => $duration,
                'timestamp' => now()->toIso8601String(),
            ];

            $response->setContent(json_encode($original, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        }

        return $response;
    }
}
