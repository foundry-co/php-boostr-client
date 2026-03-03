<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

use FoundryCo\Boostr\Support\PaginatedResponse;
use FoundryCo\Boostr\Support\QueryBuilder;

class DisplayLineItems extends Resource
{
    protected function endpoint(): string
    {
        return '/display_line_items';
    }

    /**
     * Get all display line items for a specific IO.
     */
    public function forIo(int $ioId, array|QueryBuilder $query = []): PaginatedResponse
    {
        $params = $query instanceof QueryBuilder ? $query->toArray() : $query;
        $page = $params['page'] ?? 1;
        $perPage = $params['per_page'] ?? 1000;

        $response = $this->client->get("/ios/{$ioId}/display_line_items", $params);

        return new PaginatedResponse(
            data: $response,
            page: $page,
            perPage: $perPage,
        );
    }

    /**
     * Get a specific display line item for an IO.
     */
    public function findForIo(int $ioId, int $displayLineItemId): array
    {
        return $this->client->get("/ios/{$ioId}/display_line_items/{$displayLineItemId}");
    }

    /**
     * Create a new display line item for an IO.
     */
    public function createForIo(int $ioId, array $data): array
    {
        return $this->client->post("/ios/{$ioId}/display_line_items", [
            'display_line_item' => $data,
        ]);
    }

    /**
     * Update a display line item for an IO.
     */
    public function updateForIo(int $ioId, int $displayLineItemId, array $data): array
    {
        return $this->client->put("/ios/{$ioId}/display_line_items/{$displayLineItemId}", [
            'display_line_item' => $data,
        ]);
    }
}
