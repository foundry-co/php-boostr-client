<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
*/

// Uses the base TestCase for all tests

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
*/

// Custom expectations

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
*/

/**
 * Create a mock HTTP client with pre-configured responses.
 */
function createMockHttpClient(array $responses = []): \GuzzleHttp\Client
{
    $mock = new \GuzzleHttp\Handler\MockHandler($responses);
    $handlerStack = \GuzzleHttp\HandlerStack::create($mock);

    return new \GuzzleHttp\Client(['handler' => $handlerStack]);
}

/**
 * Create a mock HTTP client with history tracking.
 */
function createMockHttpClientWithHistory(array $responses, array &$history): \GuzzleHttp\Client
{
    $mock = new \GuzzleHttp\Handler\MockHandler($responses);
    $handlerStack = \GuzzleHttp\HandlerStack::create($mock);
    $handlerStack->push(\GuzzleHttp\Middleware::history($history));

    return new \GuzzleHttp\Client(['handler' => $handlerStack]);
}

/**
 * Create a successful JSON response.
 */
function createJsonResponse(array $body, int $status = 200): \GuzzleHttp\Psr7\Response
{
    return new \GuzzleHttp\Psr7\Response(
        $status,
        ['Content-Type' => 'application/json'],
        json_encode($body)
    );
}

/**
 * Create an authenticated Boostr client with a mock HTTP client.
 */
function createAuthenticatedClient(array $responses = []): \FoundryCo\Boostr\BoostrClient
{
    $httpClient = createMockHttpClient($responses);
    $client = new \FoundryCo\Boostr\BoostrClient(httpClient: $httpClient);
    $client->setToken('test-token');

    return $client;
}
