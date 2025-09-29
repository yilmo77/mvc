<?php

declare(strict_types=1);

namespace MVC\Core;

use Random\RandomException;

/**
 * CSRF protection utility
 */
class Csrf
{
    /**
     * Generate CSRF token
     * @return string
     * @throws RandomException
     */
    public static function generateToken(): string
    {
        $token = bin2hex(random_bytes(32));
        $_SESSION['csrf_token'] = $token;
        return $token;
    }

    /**
     * Verify CSRF token
     * @param string $token Token to verify
     * @return bool
     */
    public static function verifyToken(string $token): bool
    {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
}