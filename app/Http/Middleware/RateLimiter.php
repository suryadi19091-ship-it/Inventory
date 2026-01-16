<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/**
 * Rate Limiter Middleware
 * 
 * Simple IP-based rate limiting to protect against:
 * - Brute force attacks
 * - DDoS attempts
 * - API abuse
 */
class RateLimiter
{
    /**
     * Maximum number of requests allowed
     */
    protected int $maxAttempts = 60;

    /**
     * Time window in seconds
     */
    protected int $decayMinutes = 1;

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, int $maxAttempts = 60, int $decayMinutes = 1): Response
    {
        $this->maxAttempts = $maxAttempts;
        $this->decayMinutes = $decayMinutes;

        $key = $this->resolveRequestSignature($request);

        if ($this->tooManyAttempts($key)) {
            Log::warning('Rate limit exceeded', [
                'ip' => $request->ip(),
                'path' => $request->path(),
                'user_agent' => $request->userAgent(),
            ]);

            return response()->json([
                'message' => 'Too many requests. Please try again later.',
                'retry_after' => $this->getRetryAfter($key),
            ], 429);
        }

        $this->hit($key);

        $response = $next($request);

        return $this->addHeaders(
            $response,
            $this->maxAttempts,
            $this->remainingAttempts($key)
        );
    }

    /**
     * Resolve the request signature for rate limiting
     */
    protected function resolveRequestSignature(Request $request): string
    {
        return sha1(implode('|', [
            $request->ip(),
            $request->path(),
        ]));
    }

    /**
     * Check if too many attempts have been made
     */
    protected function tooManyAttempts(string $key): bool
    {
        $attempts = cache()->get($key, 0);
        return $attempts >= $this->maxAttempts;
    }

    /**
     * Record a hit
     */
    protected function hit(string $key): void
    {
        $attempts = cache()->get($key, 0);
        cache()->put($key, $attempts + 1, now()->addMinutes($this->decayMinutes));
    }

    /**
     * Get remaining attempts
     */
    protected function remainingAttempts(string $key): int
    {
        $attempts = cache()->get($key, 0);
        return max(0, $this->maxAttempts - $attempts);
    }

    /**
     * Get retry after time in seconds
     */
    protected function getRetryAfter(string $key): int
    {
        return $this->decayMinutes * 60;
    }

    /**
     * Add rate limit headers to response
     */
    protected function addHeaders(Response $response, int $maxAttempts, int $remainingAttempts): Response
    {
        $response->headers->set('X-RateLimit-Limit', $maxAttempts);
        $response->headers->set('X-RateLimit-Remaining', $remainingAttempts);

        return $response;
    }
}
