<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

use FoundryCo\Boostr\Support\PaginatedResponse;
use FoundryCo\Boostr\Support\QueryBuilder;

class ContentFees extends Resource
{
    protected function endpoint(): string
    {
        return '/content_fees';
    }

    /**
     * Get all content fees for a specific IO.
     */
    public function forIo(int $ioId, array|QueryBuilder $query = []): PaginatedResponse
    {
        $params = $query instanceof QueryBuilder ? $query->toArray() : $query;
        $page = $params['page'] ?? 1;
        $perPage = $params['per_page'] ?? 1000;

        $response = $this->client->get("/ios/{$ioId}/content_fees", $params);

        return new PaginatedResponse(
            data: $response,
            page: $page,
            perPage: $perPage,
        );
    }

    /**
     * Get a specific content fee for an IO.
     */
    public function findForIo(int $ioId, int $contentFeeId): array
    {
        return $this->client->get("/ios/{$ioId}/content_fees/{$contentFeeId}");
    }

    /**
     * Create a new content fee for an IO.
     */
    public function createForIo(int $ioId, array $data): array
    {
        return $this->client->post("/ios/{$ioId}/content_fees", [
            'content_fee' => $data,
        ]);
    }

    /**
     * Update a content fee for an IO.
     */
    public function updateForIo(int $ioId, int $contentFeeId, array $data): array
    {
        return $this->client->put("/ios/{$ioId}/content_fees/{$contentFeeId}", [
            'content_fee' => $data,
        ]);
    }
}
