<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Exceptions;

class AuthenticationException extends BoostrException
{
    public static function invalidCredentials(): self
    {
        return new self('Invalid email or password provided.');
    }

    public static function tokenExpired(): self
    {
        return new self('Authentication token has expired.');
    }

    public static function missingToken(): self
    {
        return new self('No authentication token available. Please authenticate first.');
    }
}
