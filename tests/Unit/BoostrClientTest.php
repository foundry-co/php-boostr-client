<?php

declare(strict_types=1);

use FoundryCo\Boostr\BoostrClient;
use FoundryCo\Boostr\Exceptions\ApiException;
use FoundryCo\Boostr\Exceptions\AuthenticationException;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

describe('BoostrClient', function () {
    describe('authentication', function () {
        it('authenticates with valid credentials', function () {
            $client = new BoostrClient();
            $client->withMockClient(new MockClient([
                MockResponse::make(['jwt' => 'test-token-123'], 200),
            ]));

            $result = $client->authenticate('test@example.com', 'password123');

            expect($result)->toBeInstanceOf(BoostrClient::class);
            expect($client->getToken())->toBe('test-token-123');
            expect($client->isAuthenticated())->toBeTrue();
        });

        it('throws exception when authentication response missing jwt', function () {
            $client = new BoostrClient();
            $client->withMockClient(new MockClient([
                MockResponse::make(['error' => 'something went wrong'], 200),
            ]));

            expect(fn () => $client->authenticate('test@example.com', 'password'))
                ->toThrow(AuthenticationException::class);
        });

        it('throws authentication exception on 401 during auth', function () {
            $client = new BoostrClient();
            $client->withMockClient(new MockClient([
                MockResponse::make(['error' => 'Invalid credentials'], 401),
            ]));

            expect(fn () => $client->authenticate('invalid@example.com', 'wrong'))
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
        it('makes authenticated GET request', function () {
            $responseData = [
                ['id' => 1, 'name' => 'Account 1'],
                ['id' => 2, 'name' => 'Account 2'],
            ];

            $client = createAuthenticatedClient([
                MockResponse::make($responseData, 200),
            ]);

            $result = $client->accounts()->all();

            expect($result->getData())->toBe($responseData);
        });

        it('handles 404 errors', function () {
            $client = createAuthenticatedClient([
                MockResponse::make(['error' => 'Not found'], 404),
            ]);

            expect(fn () => $client->accounts()->find(99999))
                ->toThrow(ApiException::class);
        });

        it('handles rate limiting', function () {
            $client = createAuthenticatedClient([
                MockResponse::make(['error' => 'Rate limited'], 429),
            ]);

            expect(fn () => $client->accounts()->all())
                ->toThrow(ApiException::class, 'rate limit');
        });

        it('handles expired token', function () {
            $client = createAuthenticatedClient([
                MockResponse::make(['error' => 'Token expired'], 401),
            ]);

            expect(fn () => $client->accounts()->all())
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
