<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

use FoundryCo\Boostr\Support\PaginatedResponse;
use FoundryCo\Boostr\Support\QueryBuilder;

class InventoryItemPeriods extends Resource
{
    protected function endpoint(): string
    {
        throw new \BadMethodCallException('Inventory item periods must be accessed through an inventory item.');
    }

    /**
     * Inventory item periods don't have a global endpoint.
     */
    public function all(array|QueryBuilder $query = []): PaginatedResponse
    {
        throw new \BadMethodCallException('Inventory item periods must be accessed through an inventory item.');
    }

    /**
     * Inventory item periods don't have a global endpoint.
     */
    public function find(int|string $id): array
    {
        throw new \BadMethodCallException('Inventory item periods must be accessed through an inventory item.');
    }

    /**
     * Get all available periods for a specific inventory item.
     */
    public function forItem(int $itemId, array|QueryBuilder $query = []): PaginatedResponse
    {
        $params = $query instanceof QueryBuilder ? $query->toArray() : $query;
        $page = $params['page'] ?? 1;
        $perPage = $params['per_page'] ?? 1000;

        $response = $this->client->get("/settings/inventory_managements/items/{$itemId}/available_periods", $params);

        return new PaginatedResponse(
            data: $response,
            page: $page,
            perPage: $perPage,
        );
    }

    /**
     * Create available periods for an inventory item.
     *
     * @param int $itemId The inventory item ID
     * @param array $periods Array of period data
     */
    public function createForItem(int $itemId, array $periods): array
    {
        return $this->client->post("/settings/inventory_managements/items/{$itemId}/available_periods", [
            'periods' => $periods,
        ]);
    }

    /**
     * Update an available period for an inventory item.
     */
    public function updateForItem(int $itemId, int $periodId, array $data): array
    {
        return $this->client->put("/settings/inventory_managements/items/{$itemId}/available_periods/{$periodId}", $data);
    }

    /**
     * Delete an available period from an inventory item.
     */
    public function deleteForItem(int $itemId, int $periodId): array
    {
        return $this->client->delete("/settings/inventory_managements/items/{$itemId}/available_periods/{$periodId}");
    }
}
