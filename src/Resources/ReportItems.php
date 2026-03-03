<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

use FoundryCo\Boostr\Support\PaginatedResponse;
use FoundryCo\Boostr\Support\QueryBuilder;

class ReportItems extends Resource
{
    protected function endpoint(): string
    {
        return '/reports/items';
    }

    /**
     * Report items don't support listing.
     */
    public function all(array|QueryBuilder $query = []): PaginatedResponse
    {
        throw new \BadMethodCallException('Report items do not support listing.');
    }

    /**
     * Report items don't support individual retrieval.
     */
    public function find(int|string $id): array
    {
        throw new \BadMethodCallException('Report items do not support individual retrieval.');
    }

    /**
     * Create report items.
     *
     * @param int $reportUnitId The report unit ID
     * @param array $data Array of report item data
     */
    public function create(int $reportUnitId, array $data): array
    {
        return $this->client->post($this->endpoint(), [
            'report_item' => [
                'report_unit_id' => $reportUnitId,
                'data' => $data,
            ],
        ]);
    }

    /**
     * Delete report items.
     *
     * @param int $reportUnitId The report unit ID
     * @param array $ids Array of report item IDs to delete
     */
    public function deleteItems(int $reportUnitId, array $ids): array
    {
        return $this->client->request('DELETE', '/reports/items', [
            'json' => [
                'ids' => $ids,
                'report_item' => [
                    'report_unit_id' => $reportUnitId,
                ],
            ],
        ]);
    }
}
