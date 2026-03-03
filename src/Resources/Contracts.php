<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

class Contracts extends Resource
{
    protected function endpoint(): string
    {
        return '/contracts';
    }

    /**
     * Create a new contract.
     */
    public function create(array $data): array
    {
        return $this->client->post($this->endpoint(), [
            'contract' => $data,
        ]);
    }

    /**
     * Update a contract.
     */
    public function update(int $id, array $data): array
    {
        return $this->client->put($this->endpoint() . "/{$id}", [
            'contract' => $data,
        ]);
    }

    /**
     * Delete a contract.
     */
    public function delete(int $id): array
    {
        return $this->client->delete($this->endpoint() . "/{$id}");
    }
}
