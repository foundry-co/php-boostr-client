<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

class Integrations extends Resource
{
    protected function endpoint(): string
    {
        return '/integrations';
    }

    /**
     * Integrations do not support individual retrieval.
     */
    public function find(int|string $id): array
    {
        throw new \BadMethodCallException('Integrations do not support individual retrieval.');
    }

    /**
     * Create a new integration.
     */
    public function create(array $data): array
    {
        return $this->client->post($this->endpoint(), [
            'integration' => $data,
        ]);
    }

    /**
     * Update an integration.
     */
    public function update(int $id, array $data): array
    {
        return $this->client->put($this->endpoint() . "/{$id}", [
            'integration' => $data,
        ]);
    }
}
