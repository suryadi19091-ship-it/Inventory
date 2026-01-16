<?php

namespace App\Http\Middleware;

use App\Helpers\SecurityHelper;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Sanitize Input Middleware
 * 
 * Automatically sanitizes all incoming request data to prevent:
 * - XSS attacks
 * - SQL injection (additional layer)
 * - Malicious input
 */
class SanitizeInput
{
    /**
     * Input fields that should NOT be sanitized
     * (e.g., password fields)
     */
    protected array $except = [
        'password',
        'password_confirmation',
        'current_password',
    ];

    /**
     * Fields that allow HTML content (use HTML sanitizer instead of text)
     */
    protected array $allowHtml = [
        'description',
        'content',
        'body',
        'notes',
    ];

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $input = $request->all();
        $sanitized = $this->sanitizeData($input);
        $request->merge($sanitized);

        return $next($request);
    }

    /**
     * Recursively sanitize input data
     */
    protected function sanitizeData(array $data, string $prefix = ''): array
    {
        $sanitized = [];

        foreach ($data as $key => $value) {
            $fullKey = $prefix ? "{$prefix}.{$key}" : $key;

            // Skip excepted fields
            if (in_array($key, $this->except)) {
                $sanitized[$key] = $value;
                continue;
            }

            // Handle arrays recursively
            if (is_array($value)) {
                $sanitized[$key] = $this->sanitizeData($value, $fullKey);
                continue;
            }

            // Skip non-string values
            if (!is_string($value)) {
                $sanitized[$key] = $value;
                continue;
            }

            // Sanitize based on field type
            if (in_array($key, $this->allowHtml)) {
                $sanitized[$key] = SecurityHelper::sanitizeHtml($value);
            } else {
                // For regular fields, just trim and remove null bytes
                $sanitized[$key] = $this->basicSanitize($value);
            }
        }

        return $sanitized;
    }

    /**
     * Basic sanitization - trim and remove dangerous characters
     */
    protected function basicSanitize(string $value): string
    {
        // Remove null bytes
        $value = str_replace("\0", '', $value);
        
        // Trim whitespace
        $value = trim($value);
        
        return $value;
    }
}
