<?php

namespace App\Helpers;

/**
 * Security Helper Class
 * 
 * Provides various security utilities including:
 * - HTML Sanitization (XSS Prevention)
 * - Input Sanitization
 * - Output Encoding
 */
class SecurityHelper
{
    /**
     * Allowed HTML tags and their attributes for rich content
     */
    private static array $allowedTags = [
        'p' => [],
        'br' => [],
        'strong' => [],
        'b' => [],
        'em' => [],
        'i' => [],
        'u' => [],
        'ul' => [],
        'ol' => [],
        'li' => [],
        'h1' => [],
        'h2' => [],
        'h3' => [],
        'h4' => [],
        'h5' => [],
        'h6' => [],
        'a' => ['href', 'title', 'target'],
        'img' => ['src', 'alt', 'title', 'width', 'height'],
        'blockquote' => [],
        'span' => ['class'],
        'div' => ['class'],
    ];

    /**
     * Sanitize HTML content - removes dangerous tags and attributes
     * 
     * @param string|null $html Raw HTML content
     * @param bool $stripAllTags If true, removes ALL HTML tags
     * @return string Sanitized content
     */
    public static function sanitizeHtml(?string $html, bool $stripAllTags = false): string
    {
        if (empty($html)) {
            return '';
        }

        // Remove null bytes
        $html = str_replace("\0", '', $html);

        // Remove script tags and content
        $html = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', '', $html);
        
        // Remove style tags and content
        $html = preg_replace('/<style\b[^>]*>(.*?)<\/style>/is', '', $html);
        
        // Remove event handlers (onclick, onerror, etc.)
        $html = preg_replace('/\s*on\w+\s*=\s*["\'][^"\']*["\']/i', '', $html);
        $html = preg_replace('/\s*on\w+\s*=\s*[^\s>]*/i', '', $html);
        
        // Remove javascript: and data: URLs
        $html = preg_replace('/\b(javascript|data|vbscript):/i', '', $html);

        if ($stripAllTags) {
            return strip_tags($html);
        }

        // Build allowed tags string for strip_tags
        $allowedTagsStr = '';
        foreach (array_keys(self::$allowedTags) as $tag) {
            $allowedTagsStr .= '<' . $tag . '>';
        }

        return strip_tags($html, $allowedTagsStr);
    }

    /**
     * Sanitize plain text input - escapes HTML entities
     * 
     * @param string|null $text Raw text input
     * @return string Sanitized text
     */
    public static function sanitizeText(?string $text): string
    {
        if (empty($text)) {
            return '';
        }

        // Remove null bytes
        $text = str_replace("\0", '', $text);
        
        // Convert special characters to HTML entities
        return htmlspecialchars($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    /**
     * Sanitize filename - removes dangerous characters
     * 
     * @param string $filename Original filename
     * @return string Safe filename
     */
    public static function sanitizeFilename(string $filename): string
    {
        // Remove path traversal sequences
        $filename = str_replace(['../', '..\\', '..'], '', $filename);
        
        // Remove null bytes
        $filename = str_replace("\0", '', $filename);
        
        // Keep only safe characters
        $filename = preg_replace('/[^a-zA-Z0-9._-]/', '_', $filename);
        
        // Remove multiple consecutive underscores
        $filename = preg_replace('/_+/', '_', $filename);
        
        return trim($filename, '_');
    }

    /**
     * Sanitize email address
     * 
     * @param string|null $email Raw email
     * @return string|null Sanitized email or null if invalid
     */
    public static function sanitizeEmail(?string $email): ?string
    {
        if (empty($email)) {
            return null;
        }

        $email = filter_var($email, FILTER_SANITIZE_EMAIL);
        
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return strtolower($email);
        }

        return null;
    }

    /**
     * Sanitize phone number - keeps only digits and common symbols
     * 
     * @param string|null $phone Raw phone number
     * @return string Sanitized phone number
     */
    public static function sanitizePhone(?string $phone): string
    {
        if (empty($phone)) {
            return '';
        }

        return preg_replace('/[^0-9+\-\s()]/', '', $phone);
    }

    /**
     * Sanitize URL
     * 
     * @param string|null $url Raw URL
     * @return string|null Sanitized URL or null if invalid
     */
    public static function sanitizeUrl(?string $url): ?string
    {
        if (empty($url)) {
            return null;
        }

        $url = filter_var($url, FILTER_SANITIZE_URL);
        
        if (filter_var($url, FILTER_VALIDATE_URL)) {
            // Only allow http and https
            if (preg_match('/^https?:\/\//i', $url)) {
                return $url;
            }
        }

        return null;
    }

    /**
     * Sanitize integer
     * 
     * @param mixed $value Raw value
     * @param int $default Default value if invalid
     * @return int Sanitized integer
     */
    public static function sanitizeInt($value, int $default = 0): int
    {
        $sanitized = filter_var($value, FILTER_SANITIZE_NUMBER_INT);
        $validated = filter_var($sanitized, FILTER_VALIDATE_INT);
        
        return $validated !== false ? (int) $validated : $default;
    }

    /**
     * Sanitize decimal/float
     * 
     * @param mixed $value Raw value
     * @param float $default Default value if invalid
     * @return float Sanitized float
     */
    public static function sanitizeFloat($value, float $default = 0.0): float
    {
        $sanitized = filter_var($value, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $validated = filter_var($sanitized, FILTER_VALIDATE_FLOAT);
        
        return $validated !== false ? (float) $validated : $default;
    }

    /**
     * Generate CSRF token
     * 
     * @return string CSRF token
     */
    public static function generateCsrfToken(): string
    {
        return bin2hex(random_bytes(32));
    }

    /**
     * Hash sensitive data for logging (masks most of the content)
     * 
     * @param string $data Sensitive data
     * @param int $visibleChars Number of visible characters at start and end
     * @return string Masked string
     */
    public static function maskSensitiveData(string $data, int $visibleChars = 4): string
    {
        $length = strlen($data);
        
        if ($length <= $visibleChars * 2) {
            return str_repeat('*', $length);
        }

        $start = substr($data, 0, $visibleChars);
        $end = substr($data, -$visibleChars);
        $masked = str_repeat('*', $length - ($visibleChars * 2));

        return $start . $masked . $end;
    }

    /**
     * Validate and sanitize array of data
     * 
     * @param array $data Input data
     * @param array $rules Sanitization rules
     * @return array Sanitized data
     */
    public static function sanitizeArray(array $data, array $rules): array
    {
        $sanitized = [];

        foreach ($rules as $key => $type) {
            if (!isset($data[$key])) {
                continue;
            }

            $value = $data[$key];

            switch ($type) {
                case 'text':
                    $sanitized[$key] = self::sanitizeText($value);
                    break;
                case 'html':
                    $sanitized[$key] = self::sanitizeHtml($value);
                    break;
                case 'email':
                    $sanitized[$key] = self::sanitizeEmail($value);
                    break;
                case 'phone':
                    $sanitized[$key] = self::sanitizePhone($value);
                    break;
                case 'url':
                    $sanitized[$key] = self::sanitizeUrl($value);
                    break;
                case 'int':
                    $sanitized[$key] = self::sanitizeInt($value);
                    break;
                case 'float':
                    $sanitized[$key] = self::sanitizeFloat($value);
                    break;
                case 'filename':
                    $sanitized[$key] = self::sanitizeFilename($value);
                    break;
                default:
                    $sanitized[$key] = self::sanitizeText($value);
            }
        }

        return $sanitized;
    }
}
