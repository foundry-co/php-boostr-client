<?php

declare(strict_types=1);

namespace FoundryCo\Boostr;

use FoundryCo\Boostr\Exceptions\ApiException;
use FoundryCo\Boostr\Exceptions\AuthenticationException;
use Saloon\Http\Connector;
use Saloon\Http\Response;
use Saloon\Traits\Plugins\AlwaysThrowOnErrors;

class BoostrConnector extends Connector
{
    use AlwaysThrowOnErrors;

    public const ACCEPT_PUBLIC = 'application/vnd.boostr.public, application/json';
    public const ACCEPT_DATAEXPORT = 'application/vnd.boostr.dataexport, application/json';

    protected const DEFAULT_BASE_URL = 'https://app.boostr.com';

    public function __construct(
        protected string $baseUrl = self::DEFAULT_BASE_URL,
    ) {
        $this->baseUrl = rtrim($baseUrl, '/');
    }

    public function resolveBaseUrl(): string
    {
        return $this->baseUrl;
    }

    protected function defaultHeaders(): array
    {
        return [
            'Content-Type' => 'application/json;charset=UTF-8',
            'Accept' => self::ACCEPT_PUBLIC,
            'Accept-Encoding' => 'gzip, deflate',
        ];
    }

    public function hasRequestFailed(Response $response): ?bool
    {
        return $response->status() >= 400;
    }

    public function getRequestException(Response $response, ?\Throwable $senderException): ?\Throwable
    {
        $status = $response->status();

        if ($status === 401) {
            return AuthenticationException::tokenExpired();
        }

        if ($status === 429) {
            return ApiException::rateLimited();
        }

        return ApiException::fromResponse($response->getPsrResponse());
    }
}
