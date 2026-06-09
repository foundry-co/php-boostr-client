<?php

declare(strict_types=1);

use FoundryCo\Boostr\BoostrClient;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

/**
 * Create a MockClient with a sequence of responses.
 */
function createMockClient(array $responses = []): MockClient
{
    return new MockClient($responses);
}

/**
 * Create a MockResponse with a JSON body.
 */
function createJsonResponse(array $body, int $status = 200): MockResponse
{
    return MockResponse::make($body, $status);
}

/**
 * Create an authenticated BoostrClient with queued mock responses.
 */
function createAuthenticatedClient(array $responses = []): BoostrClient
{
    $client = new BoostrClient();
    $client->setToken('test-token');
    $client->withMockClient(new MockClient($responses));

    return $client;
}
