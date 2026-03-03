<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

use FoundryCo\Boostr\Support\PaginatedResponse;
use FoundryCo\Boostr\Support\QueryBuilder;

class DealAccess extends Resource
{
    protected function endpoint(): string
    {
        throw new \BadMethodCallException('Deal access must be accessed through a deal.');
    }

    /**
     * Deal access doesn't have a global endpoint.
     */
    public function all(array|QueryBuilder $query = []): PaginatedResponse
    {
        throw new \BadMethodCallException('Deal access must be accessed through a deal.');
    }

    /**
     * Deal access doesn't have a global endpoint.
     */
    public function find(int|string $id): array
    {
        throw new \BadMethodCallException('Deal access must be accessed through a deal.');
    }

    /**
     * Get access information for a specific deal.
     */
    public function forDeal(int $dealId): array
    {
        return $this->client->get("/deals_access/{$dealId}");
    }
}
