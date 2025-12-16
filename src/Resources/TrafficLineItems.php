<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

class TrafficLineItems extends Resource
{
    protected function endpoint(): string
    {
        return '/traffic_line_items';
    }

    /**
     * Traffic line items only supports listing, not individual retrieval.
     */
    public function find(int|string $id): array
    {
        throw new \BadMethodCallException('Traffic line items do not support individual retrieval.');
    }
}
