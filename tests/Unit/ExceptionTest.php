<?php

declare(strict_types=1);

use FoundryCo\Boostr\Exceptions\ApiException;
use FoundryCo\Boostr\Exceptions\AuthenticationException;
use FoundryCo\Boostr\Exceptions\BoostrException;
use GuzzleHttp\Psr7\Response;

describe('BoostrException', function () {
    it('extends base Exception', function () {
        $exception = new BoostrException('Test error');

        expect($exception)->toBeInstanceOf(Exception::class);
        expect($exception->getMessage())->toBe('Test error');
    });
});

describe('AuthenticationException', function () {
    it('extends BoostrException', function () {
        $exception = new AuthenticationException('Auth error');

        expect($exception)->toBeInstanceOf(BoostrException::class);
    });

    it('creates invalid credentials exception', function () {
        $exception = AuthenticationException::invalidCredentials();

        expect($exception)->toBeInstanceOf(AuthenticationException::class);
        expect($exception->getMessage())->toContain('Invalid');
    });

    it('creates token expired exception', function () {
        $exception = AuthenticationException::tokenExpired();

        expect($exception)->toBeInstanceOf(AuthenticationException::class);
        expect($exception->getMessage())->toContain('expired');
    });

    it('creates missing token exception', function () {
        $exception = AuthenticationException::missingToken();

        expect($exception)->toBeInstanceOf(AuthenticationException::class);
        expect($exception->getMessage())->toContain('token');
    });
});

describe('ApiException', function () {
    it('extends BoostrException', function () {
        $exception = new ApiException('API error');

        expect($exception)->toBeInstanceOf(BoostrException::class);
    });

    it('creates from response with error message', function () {
        $response = new Response(
            400,
            ['Content-Type' => 'application/json'],
            json_encode(['error' => 'Bad request data'])
        );

        $exception = ApiException::fromResponse($response);

        expect($exception->getMessage())->toBe('Bad request data');
        expect($exception->getCode())->toBe(400);
        expect($exception->getResponse())->toBe($response);
        expect($exception->getErrorBody())->toBe(['error' => 'Bad request data']);
    });

    it('creates from response with message field', function () {
        $response = new Response(
            422,
            ['Content-Type' => 'application/json'],
            json_encode(['message' => 'Validation failed'])
        );

        $exception = ApiException::fromResponse($response);

        expect($exception->getMessage())->toBe('Validation failed');
    });

    it('creates from response with fallback message', function () {
        $response = new Response(
            500,
            ['Content-Type' => 'application/json'],
            json_encode(['foo' => 'bar'])
        );

        $exception = ApiException::fromResponse($response);

        expect($exception->getMessage())->toContain('500');
    });

    it('creates not found exception', function () {
        $exception = ApiException::notFound('Account', 123);

        expect($exception->getMessage())->toContain('Account');
        expect($exception->getMessage())->toContain('123');
        expect($exception->getCode())->toBe(404);
    });

    it('creates rate limited exception', function () {
        $exception = ApiException::rateLimited();

        expect($exception->getMessage())->toContain('rate limit');
        expect($exception->getCode())->toBe(429);
    });

    it('returns null for response when not set', function () {
        $exception = new ApiException('Test');

        expect($exception->getResponse())->toBeNull();
        expect($exception->getErrorBody())->toBeNull();
    });
});
