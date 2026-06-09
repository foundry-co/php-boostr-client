<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Requests;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class AuthenticateRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        private string $email,
        private string $password,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/user_token';
    }

    protected function defaultBody(): array
    {
        return [
            'auth' => [
                'email' => $this->email,
                'password' => $this->password,
            ],
        ];
    }
}
