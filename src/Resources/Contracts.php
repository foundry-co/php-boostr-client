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
        return $this->httpPost($this->endpoint(), [
            'contract' => $data,
        ]);
    }

    /**
     * Update a contract.
     */
    public function update(int $id, array $data): array
    {
        return $this->httpPut($this->endpoint() . "/{$id}", [
            'contract' => $data,
        ]);
    }

    /**
     * Delete a contract.
     */
    public function delete(int $id): array
    {
        return $this->httpDelete($this->endpoint() . "/{$id}");
    }
}
