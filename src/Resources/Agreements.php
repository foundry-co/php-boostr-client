<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

class Agreements extends Resource
{
    protected function endpoint(): string
    {
        return '/agreements';
    }

    /**
     * Create a new agreement.
     */
    public function create(array $data): array
    {
        return $this->client->post($this->endpoint(), [
            'agreement' => $data,
        ]);
    }

    /**
     * Update an agreement.
     */
    public function update(int $id, array $data): array
    {
        return $this->client->put($this->endpoint() . "/{$id}", [
            'agreement' => $data,
        ]);
    }

    /**
     * Delete an agreement.
     */
    public function delete(int $id): array
    {
        return $this->client->delete($this->endpoint() . "/{$id}");
    }
}
