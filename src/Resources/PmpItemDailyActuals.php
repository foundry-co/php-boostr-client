<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

use FoundryCo\Boostr\Support\PaginatedResponse;
use FoundryCo\Boostr\Support\QueryBuilder;

class PmpItemDailyActuals extends Resource
{
    protected function endpoint(): string
    {
        throw new \BadMethodCallException('PMP item daily actuals must be accessed through a PMP and PMP item.');
    }

    /**
     * PMP item daily actuals don't have a global endpoint.
     */
    public function all(array|QueryBuilder $query = []): PaginatedResponse
    {
        throw new \BadMethodCallException('PMP item daily actuals must be accessed through a PMP and PMP item.');
    }

    /**
     * PMP item daily actuals don't have a global endpoint.
     */
    public function find(int|string $id): array
    {
        throw new \BadMethodCallException('PMP item daily actuals must be accessed through a PMP and PMP item.');
    }

    /**
     * Get all daily actuals for a specific PMP item.
     */
    public function forPmpItem(int $pmpId, int $pmpItemId, array|QueryBuilder $query = []): PaginatedResponse
    {
        $params = $query instanceof QueryBuilder ? $query->toArray() : $query;
        $page = $params['page'] ?? 1;
        $perPage = $params['per_page'] ?? 1000;

        $response = $this->client->get("/pmps/{$pmpId}/pmp_items/{$pmpItemId}/pmp_item_daily_actuals", $params);

        return new PaginatedResponse(
            data: $response,
            page: $page,
            perPage: $perPage,
        );
    }

    /**
     * Get a specific daily actual for a PMP item.
     */
    public function findForPmpItem(int $pmpId, int $pmpItemId, int $dailyActualId): array
    {
        return $this->client->get("/pmps/{$pmpId}/pmp_items/{$pmpItemId}/pmp_item_daily_actuals/{$dailyActualId}");
    }

    /**
     * Create a new daily actual for a PMP item.
     */
    public function createForPmpItem(int $pmpId, int $pmpItemId, array $data): array
    {
        return $this->client->post("/pmps/{$pmpId}/pmp_items/{$pmpItemId}/pmp_item_daily_actuals", [
            'pmp_item_daily_actual' => $data,
        ]);
    }

    /**
     * Update a daily actual for a PMP item.
     */
    public function updateForPmpItem(int $pmpId, int $pmpItemId, int $dailyActualId, array $data): array
    {
        return $this->client->put("/pmps/{$pmpId}/pmp_items/{$pmpItemId}/pmp_item_daily_actuals/{$dailyActualId}", [
            'pmp_item_daily_actual' => $data,
        ]);
    }

    /**
     * Delete a daily actual from a PMP item.
     */
    public function deleteForPmpItem(int $pmpId, int $pmpItemId, int $dailyActualId): array
    {
        return $this->client->delete("/pmps/{$pmpId}/pmp_items/{$pmpItemId}/pmp_item_daily_actuals/{$dailyActualId}");
    }
}
