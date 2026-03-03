<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

use FoundryCo\Boostr\Support\PaginatedResponse;
use FoundryCo\Boostr\Support\QueryBuilder;

class IoLineItems extends Resource
{
    protected function endpoint(): string
    {
        return '/line_items';
    }

    /**
     * Get all line items for a specific IO.
     */
    public function forIo(int $ioId, array|QueryBuilder $query = []): PaginatedResponse
    {
        $params = $query instanceof QueryBuilder ? $query->toArray() : $query;
        $page = $params['page'] ?? 1;
        $perPage = $params['per_page'] ?? 1000;

        $response = $this->client->get("/ios/{$ioId}/line_items", $params);

        return new PaginatedResponse(
            data: $response,
            page: $page,
            perPage: $perPage,
        );
    }

    /**
     * Get a specific line item for an IO.
     */
    public function findForIo(int $ioId, int $lineItemId): array
    {
        return $this->client->get("/ios/{$ioId}/line_items/{$lineItemId}");
    }

    /**
     * Create a new line item for an IO.
     *
     * @param int $ioId The IO ID
     * @param array $data Line item data (product_id, line_start_date, line_end_date, budget, etc.)
     */
    public function createForIo(int $ioId, array $data): array
    {
        return $this->client->post("/ios/{$ioId}/line_items", [
            'line_item' => $data,
        ]);
    }

    /**
     * Update a line item for an IO.
     *
     * @param int $ioId The IO ID
     * @param int $lineItemId The line item ID
     * @param array $data Fields to update (line_start_date, line_end_date, budget, etc.)
     */
    public function updateForIo(int $ioId, int $lineItemId, array $data): array
    {
        return $this->client->put("/ios/{$ioId}/line_items/{$lineItemId}", [
            'line_item' => $data,
        ]);
    }

    /**
     * Update the end date of a line item.
     *
     * @param int $ioId The IO ID
     * @param int $lineItemId The line item ID
     * @param string|\DateTimeInterface $endDate The new end date (Y-m-d format or DateTime)
     */
    public function updateEndDate(int $ioId, int $lineItemId, string|\DateTimeInterface $endDate): array
    {
        if ($endDate instanceof \DateTimeInterface) {
            $endDate = $endDate->format('Y-m-d');
        }

        return $this->updateForIo($ioId, $lineItemId, [
            'end_date' => $endDate,
        ]);
    }

    /**
     * Check if a line item has inventory/targeting attached.
     *
     * @param int $ioId The IO ID
     * @param int $lineItemId The line item ID
     */
    public function hasInventory(int $ioId, int $lineItemId): bool
    {
        $lineItem = $this->findForIo($ioId, $lineItemId);

        return !empty($lineItem['inventory']);
    }

    /**
     * Delete a line item from an IO.
     *
     * @param int $ioId The IO ID
     * @param int $lineItemId The line item ID
     */
    public function deleteForIo(int $ioId, int $lineItemId): array
    {
        return $this->client->delete("/ios/{$ioId}/line_items/{$lineItemId}");
    }
}
