<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

use FoundryCo\Boostr\Support\PaginatedResponse;

class ActivityTypes extends Resource
{
    protected function endpoint(): string
    {
        return '/activity_types';
    }

    /**
     * Activity types only supports listing, not individual retrieval.
     */
    public function find(int|string $id): array
    {
        throw new \BadMethodCallException('Activity types do not support individual retrieval.');
    }
}
