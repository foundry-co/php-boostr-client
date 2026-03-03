<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

use FoundryCo\Boostr\Support\PaginatedResponse;
use FoundryCo\Boostr\Support\QueryBuilder;

class InventoryItems extends Resource
{
    protected function endpoint(): string
    {
        return '/settings/inventory_managements/items';
    }

    /**
     * Inventory items don't support individual retrieval.
     */
    public function find(int|string $id): array
    {
        throw new \BadMethodCallException('Inventory items do not support individual retrieval.');
    }

    /**
     * Create inventory items.
     *
     * @param array $periods Array of inventory item period data
     */
    public function create(array $periods): array
    {
        return $this->client->post($this->endpoint(), [
            'periods' => $periods,
        ]);
    }

    /**
     * Update an inventory item.
     */
    public function update(int $id, array $data): array
    {
        return $this->client->put($this->endpoint() . "/{$id}", $data);
    }

    /**
     * Delete an inventory item.
     */
    public function delete(int $id): array
    {
        return $this->client->delete($this->endpoint() . "/{$id}");
    }
}
