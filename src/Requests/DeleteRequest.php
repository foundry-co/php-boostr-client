<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Requests;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class DeleteRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::DELETE;

    public function __construct(
        private string $endpoint,
        private array $data = [],
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api' . $this->endpoint;
    }

    protected function defaultBody(): array
    {
        return $this->data;
    }
}
