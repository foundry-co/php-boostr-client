<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

class Pmps extends Resource
{
    protected function endpoint(): string
    {
        return '/pmps';
    }

    /**
     * Create a new PMP.
     */
    public function create(array $data): array
    {
        return $this->client->post($this->endpoint(), [
            'pmp' => $data,
        ]);
    }

    /**
     * Update a PMP.
     */
    public function update(int $id, array $data): array
    {
        return $this->client->put($this->endpoint() . "/{$id}", [
            'pmp' => $data,
        ]);
    }

    /**
     * Delete a PMP.
     */
    public function delete(int $id): array
    {
        return $this->client->delete($this->endpoint() . "/{$id}");
    }
}
