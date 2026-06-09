<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

use FoundryCo\Boostr\Support\PaginatedResponse;
use FoundryCo\Boostr\Support\QueryBuilder;

class PmpItems extends Resource
{
    protected function endpoint(): string
    {
        throw new \BadMethodCallException('PMP items must be accessed through a PMP.');
    }

    /**
     * PMP items don't have a global endpoint.
     */
    public function all(array|QueryBuilder $query = []): PaginatedResponse
    {
        throw new \BadMethodCallException('PMP items must be accessed through a PMP.');
    }

    /**
     * PMP items don't have a global endpoint.
     */
    public function find(int|string $id): array
    {
        throw new \BadMethodCallException('PMP items must be accessed through a PMP.');
    }

    /**
     * Get all items for a specific PMP.
     */
    public function forPmp(int $pmpId, array|QueryBuilder $query = []): PaginatedResponse
    {
        $params = $query instanceof QueryBuilder ? $query->toArray() : $query;
        $page = $params['page'] ?? 1;
        $perPage = $params['per_page'] ?? 1000;

        $response = $this->httpGet("/pmps/{$pmpId}/pmp_items", $params);

        return new PaginatedResponse(
            data: $response,
            page: $page,
            perPage: $perPage,
        );
    }

    /**
     * Get a specific item for a PMP.
     */
    public function findForPmp(int $pmpId, int $pmpItemId): array
    {
        return $this->httpGet("/pmps/{$pmpId}/pmp_items/{$pmpItemId}");
    }

    /**
     * Create a new item for a PMP.
     */
    public function createForPmp(int $pmpId, array $data): array
    {
        return $this->httpPost("/pmps/{$pmpId}/pmp_items", [
            'pmp_item' => $data,
        ]);
    }

    /**
     * Update an item for a PMP.
     */
    public function updateForPmp(int $pmpId, int $pmpItemId, array $data): array
    {
        return $this->httpPut("/pmps/{$pmpId}/pmp_items/{$pmpItemId}", [
            'pmp_item' => $data,
        ]);
    }

    /**
     * Delete an item from a PMP.
     */
    public function deleteForPmp(int $pmpId, int $pmpItemId): array
    {
        return $this->httpDelete("/pmps/{$pmpId}/pmp_items/{$pmpItemId}");
    }
}
