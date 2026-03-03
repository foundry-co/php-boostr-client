<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

use FoundryCo\Boostr\Support\PaginatedResponse;
use FoundryCo\Boostr\Support\QueryBuilder;

class BillingCredits extends Resource
{
    protected function endpoint(): string
    {
        return '/billing/credits';
    }

    /**
     * Billing credits are read-only.
     */
    public function find(int|string $id): array
    {
        throw new \BadMethodCallException('Billing credits do not support individual retrieval.');
    }
}
