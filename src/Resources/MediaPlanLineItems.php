<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

use FoundryCo\Boostr\BoostrClient;
use FoundryCo\Boostr\Support\PaginatedResponse;
use FoundryCo\Boostr\Support\QueryBuilder;

class MediaPlanLineItems extends Resource
{
    protected function endpoint(): string
    {
        throw new \BadMethodCallException('Media plan line items must be accessed through a media plan.');
    }

    /**
     * Media plan line items don't have a global endpoint.
     */
    public function all(array|QueryBuilder $query = []): PaginatedResponse
    {
        throw new \BadMethodCallException('Media plan line items must be accessed through a media plan.');
    }

    /**
     * Media plan line items don't have a global endpoint.
     */
    public function find(int|string $id): array
    {
        throw new \BadMethodCallException('Media plan line items must be accessed through a media plan.');
    }

    /**
     * Get all line items for a specific media plan.
     */
    public function forMediaPlan(int $mediaPlanId, array|QueryBuilder $query = []): PaginatedResponse
    {
        $params = $query instanceof QueryBuilder ? $query->toArray() : $query;
        $page = $params['page'] ?? 1;
        $perPage = $params['per_page'] ?? 1000;

        $response = $this->client->get("/media_plans/{$mediaPlanId}/line_items", $params);

        return new PaginatedResponse(
            data: $response,
            page: $page,
            perPage: $perPage,
        );
    }

    /**
     * Get a specific line item for a media plan.
     */
    public function findForMediaPlan(int $mediaPlanId, int $lineItemId): array
    {
        return $this->client->get("/media_plans/{$mediaPlanId}/line_items/{$lineItemId}");
    }

    /**
     * Create a new line item for a media plan.
     */
    public function createForMediaPlan(int $mediaPlanId, array $data): array
    {
        return $this->client->post("/media_plans/{$mediaPlanId}/line_items", [
            'line_item' => $data,
        ]);
    }

    /**
     * Update a line item for a media plan.
     */
    public function updateForMediaPlan(int $mediaPlanId, int $lineItemId, array $data): array
    {
        return $this->client->put("/media_plans/{$mediaPlanId}/line_items/{$lineItemId}", [
            'line_item' => $data,
        ]);
    }

    /**
     * Remove line items (and optionally packages) from a media plan.
     *
     * The public Boostr API has no endpoint for deleting media plan line items. This uses
     * the undocumented internal endpoint the Boostr UI itself calls
     * (POST /api/media_plans/remove_package_and_lines). It only routes with
     * "Accept: application/json"; the public vendor Accept header returns 404.
     * On success Boostr returns the JSON string "ok", returned here as ['result' => 'ok'].
     *
     * @param int[] $lineItemIds
     * @param int[] $packageIds
     */
    public function removeFromMediaPlan(int $mediaPlanId, array $lineItemIds, array $packageIds = []): array
    {
        return $this->client->post('/media_plans/remove_package_and_lines', [
            'package_ids' => array_values($packageIds),
            'line_item_ids' => array_values($lineItemIds),
            'id' => $mediaPlanId,
        ], BoostrClient::ACCEPT_JSON);
    }
}
