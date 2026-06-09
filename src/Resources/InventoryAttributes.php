<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

use FoundryCo\Boostr\Support\PaginatedResponse;
use FoundryCo\Boostr\Support\QueryBuilder;

class InventoryAttributes extends Resource
{
    protected function endpoint(): string
    {
        return '/settings/inventory_managements/attributes';
    }

    /**
     * Inventory attributes don't support individual retrieval.
     */
    public function find(int|string $id): array
    {
        throw new \BadMethodCallException('Inventory attributes do not support individual retrieval.');
    }

    /**
     * Create a new inventory attribute.
     */
    public function create(array $data): array
    {
        return $this->httpPost($this->endpoint(), [
            'attributes' => $data,
        ]);
    }

    /**
     * Update an inventory attribute.
     */
    public function update(int $id, array $data): array
    {
        return $this->httpPut($this->endpoint() . "/{$id}", $data);
    }

    /**
     * Delete an inventory attribute.
     */
    public function delete(int $id): array
    {
        return $this->httpDelete($this->endpoint() . "/{$id}");
    }
}
