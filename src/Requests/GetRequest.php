<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Requests;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        private string $apiEndpoint,
        private array $queryParams = [],
        private ?string $acceptHeader = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api' . $this->apiEndpoint;
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams;
    }

    protected function defaultHeaders(): array
    {
        return $this->acceptHeader !== null ? ['Accept' => $this->acceptHeader] : [];
    }
}
