<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

use FoundryCo\Boostr\Support\PaginatedResponse;
use FoundryCo\Boostr\Support\QueryBuilder;

class DealProducts extends Resource
{
    protected function endpoint(): string
    {
        return '/deal_products';
    }

    /**
     * Get all deal products for a specific deal.
     */
    public function forDeal(int $dealId, array|QueryBuilder $query = []): PaginatedResponse
    {
        $params = $query instanceof QueryBuilder ? $query->toArray() : $query;
        $page = $params['page'] ?? 1;
        $perPage = $params['per_page'] ?? 1000;

        $response = $this->client->get("/deals/{$dealId}/deal_products", $params);

        return new PaginatedResponse(
            data: $response,
            page: $page,
            perPage: $perPage,
        );
    }

    /**
     * Get a specific deal product for a deal.
     */
    public function findForDeal(int $dealId, int $dealProductId): array
    {
        return $this->client->get("/deals/{$dealId}/deal_products/{$dealProductId}");
    }

    /**
     * Create a new deal product for a deal.
     */
    public function createForDeal(int $dealId, array $data): array
    {
        return $this->client->post("/deals/{$dealId}/deal_products", [
            'deal_product' => $data,
        ]);
    }

    /**
     * Update a deal product for a deal.
     */
    public function updateForDeal(int $dealId, int $dealProductId, array $data): array
    {
        return $this->client->put("/deals/{$dealId}/deal_products/{$dealProductId}", [
            'deal_product' => $data,
        ]);
    }

    /**
     * Delete a deal product from a deal.
     */
    public function deleteForDeal(int $dealId, int $dealProductId): array
    {
        return $this->client->delete("/deals/{$dealId}/deal_products/{$dealProductId}");
    }
}
