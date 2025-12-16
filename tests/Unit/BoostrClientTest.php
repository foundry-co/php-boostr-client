<?php

declare(strict_types=1);

use FoundryCo\Boostr\BoostrClient;
use FoundryCo\Boostr\Exceptions\ApiException;
use FoundryCo\Boostr\Exceptions\AuthenticationException;
use GuzzleHttp\Psr7\Response;

describe('BoostrClient', function () {
    describe('authentication', function () {
        it('authenticates with valid credentials', function () {
            $httpClient = createMockHttpClient([
                createJsonResponse(['jwt' => 'test-token-123']),
            ]);

            $client = new BoostrClient(httpClient: $httpClient);
            $result = $client->authenticate('test@example.com', 'password123');

            expect($result)->toBeInstanceOf(BoostrClient::class);
            expect($client->getToken())->toBe('test-token-123');
            expect($client->isAuthenticated())->toBeTrue();
        });

        it('throws exception for invalid credentials', function () {
            $httpClient = createMockHttpClient([
                new Response(401, [], json_encode(['error' => 'Invalid credentials'])),
            ]);

            $client = new BoostrClient(httpClient: $httpClient);

            expect(fn () => $client->authenticate('invalid@example.com', 'wrong'))
                ->toThrow(AuthenticationException::class);
        });

        it('throws exception when authentication response missing jwt', function () {
            $httpClient = createMockHttpClient([
                createJsonResponse(['error' => 'something went wrong']),
            ]);

            $client = new BoostrClient(httpClient: $httpClient);

            expect(fn () => $client->authenticate('test@example.com', 'password'))
                ->toThrow(AuthenticationException::class);
        });

        it('can set token manually', function () {
            $client = new BoostrClient();
            $client->setToken('manual-token');

            expect($client->getToken())->toBe('manual-token');
            expect($client->isAuthenticated())->toBeTrue();
        });

        it('reports not authenticated when no token set', function () {
            $client = new BoostrClient();

            expect($client->isAuthenticated())->toBeFalse();
            expect($client->getToken())->toBeNull();
        });
    });

    describe('requests', function () {
        it('throws exception when making request without authentication', function () {
            $client = new BoostrClient();

            expect(fn () => $client->get('/accounts'))
                ->toThrow(AuthenticationException::class);
        });

        it('makes authenticated GET request', function () {
            $responseData = [
                ['id' => 1, 'name' => 'Account 1'],
                ['id' => 2, 'name' => 'Account 2'],
            ];

            $client = createAuthenticatedClient([
                createJsonResponse($responseData),
            ]);

            $result = $client->get('/accounts');

            expect($result)->toBe($responseData);
        });

        it('includes query parameters in GET request', function () {
            $client = createAuthenticatedClient([
                createJsonResponse([]),
            ]);

            $result = $client->get('/accounts', ['page' => 2, 'per_page' => 100]);

            expect($result)->toBe([]);
        });

        it('handles 404 errors', function () {
            $httpClient = createMockHttpClient([
                new Response(404, [], json_encode(['error' => 'Not found'])),
            ]);

            $client = new BoostrClient(httpClient: $httpClient);
            $client->setToken('test-token');

            expect(fn () => $client->get('/accounts/99999'))
                ->toThrow(ApiException::class);
        });

        it('handles rate limiting', function () {
            $httpClient = createMockHttpClient([
                new Response(429, [], json_encode(['error' => 'Rate limited'])),
            ]);

            $client = new BoostrClient(httpClient: $httpClient);
            $client->setToken('test-token');

            expect(fn () => $client->get('/accounts'))
                ->toThrow(ApiException::class, 'rate limit');
        });

        it('handles expired token', function () {
            $httpClient = createMockHttpClient([
                new Response(401, [], json_encode(['error' => 'Token expired'])),
            ]);

            $client = new BoostrClient(httpClient: $httpClient);
            $client->setToken('expired-token');

            expect(fn () => $client->get('/accounts'))
                ->toThrow(AuthenticationException::class);
        });
    });

    describe('resource accessors', function () {
        it('returns Activities resource', function () {
            $client = new BoostrClient();
            expect($client->activities())->toBeInstanceOf(\FoundryCo\Boostr\Resources\Activities::class);
        });

        it('returns Accounts resource', function () {
            $client = new BoostrClient();
            expect($client->accounts())->toBeInstanceOf(\FoundryCo\Boostr\Resources\Accounts::class);
        });

        it('returns Contacts resource', function () {
            $client = new BoostrClient();
            expect($client->contacts())->toBeInstanceOf(\FoundryCo\Boostr\Resources\Contacts::class);
        });

        it('returns Deals resource', function () {
            $client = new BoostrClient();
            expect($client->deals())->toBeInstanceOf(\FoundryCo\Boostr\Resources\Deals::class);
        });

        it('returns Users resource', function () {
            $client = new BoostrClient();
            expect($client->users())->toBeInstanceOf(\FoundryCo\Boostr\Resources\Users::class);
        });

        it('returns Ios resource', function () {
            $client = new BoostrClient();
            expect($client->ios())->toBeInstanceOf(\FoundryCo\Boostr\Resources\Ios::class);
        });

        it('returns Products resource', function () {
            $client = new BoostrClient();
            expect($client->products())->toBeInstanceOf(\FoundryCo\Boostr\Resources\Products::class);
        });

        it('returns Agreements resource', function () {
            $client = new BoostrClient();
            expect($client->agreements())->toBeInstanceOf(\FoundryCo\Boostr\Resources\Agreements::class);
        });

        it('returns Teams resource', function () {
            $client = new BoostrClient();
            expect($client->teams())->toBeInstanceOf(\FoundryCo\Boostr\Resources\Teams::class);
        });

        it('returns Pmps resource', function () {
            $client = new BoostrClient();
            expect($client->pmps())->toBeInstanceOf(\FoundryCo\Boostr\Resources\Pmps::class);
        });
    });
});
