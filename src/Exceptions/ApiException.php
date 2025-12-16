<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Exceptions;

use Psr\Http\Message\ResponseInterface;

class ApiException extends BoostrException
{
    protected ?ResponseInterface $response = null;
    protected ?array $errorBody = null;

    public static function fromResponse(ResponseInterface $response): self
    {
        $body = (string) $response->getBody();
        $decoded = json_decode($body, true);

        $message = $decoded['error'] ?? $decoded['message'] ?? "API request failed with status {$response->getStatusCode()}";

        $exception = new self($message, $response->getStatusCode());
        $exception->response = $response;
        $exception->errorBody = $decoded;

        return $exception;
    }

    public static function notFound(string $resource, int|string $id): self
    {
        return new self("Resource {$resource} with ID {$id} not found.", 404);
    }

    public static function rateLimited(): self
    {
        return new self('API rate limit exceeded. Please try again later.', 429);
    }

    public function getResponse(): ?ResponseInterface
    {
        return $this->response;
    }

    public function getErrorBody(): ?array
    {
        return $this->errorBody;
    }
}
