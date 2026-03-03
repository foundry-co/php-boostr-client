<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

use FoundryCo\Boostr\Support\PaginatedResponse;
use FoundryCo\Boostr\Support\QueryBuilder;

class ItemizedCosts extends Resource
{
    protected function endpoint(): string
    {
        throw new \BadMethodCallException('Itemized costs must be accessed through an IO and line item.');
    }

    /**
     * Itemized costs don't have a global endpoint.
     */
    public function all(array|QueryBuilder $query = []): PaginatedResponse
    {
        throw new \BadMethodCallException('Itemized costs must be accessed through an IO and line item.');
    }

    /**
     * Itemized costs don't have a global endpoint.
     */
    public function find(int|string $id): array
    {
        throw new \BadMethodCallException('Itemized costs must be accessed through an IO and line item.');
    }

    /**
     * Get all itemized costs for a specific IO line item.
     */
    public function forLineItem(int $ioId, int $lineItemId, array|QueryBuilder $query = []): PaginatedResponse
    {
        $params = $query instanceof QueryBuilder ? $query->toArray() : $query;
        $page = $params['page'] ?? 1;
        $perPage = $params['per_page'] ?? 1000;

        $response = $this->client->get("/ios/{$ioId}/line_items/{$lineItemId}/itemized_costs", $params);

        return new PaginatedResponse(
            data: $response,
            page: $page,
            perPage: $perPage,
        );
    }

    /**
     * Get a specific itemized cost for an IO line item.
     */
    public function findForLineItem(int $ioId, int $lineItemId, int $itemizedCostId): array
    {
        return $this->client->get("/ios/{$ioId}/line_items/{$lineItemId}/itemized_costs/{$itemizedCostId}");
    }

    /**
     * Create a new itemized cost for an IO line item.
     */
    public function createForLineItem(int $ioId, int $lineItemId, array $data): array
    {
        return $this->client->post("/ios/{$ioId}/line_items/{$lineItemId}/itemized_costs", [
            'itemized_cost' => $data,
        ]);
    }

    /**
     * Update an itemized cost for an IO line item.
     */
    public function updateForLineItem(int $ioId, int $lineItemId, int $itemizedCostId, array $data): array
    {
        return $this->client->put("/ios/{$ioId}/line_items/{$lineItemId}/itemized_costs/{$itemizedCostId}", [
            'itemized_cost' => $data,
        ]);
    }
}
