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

    /**
     * Create a new traffic line item.
     */
    public function create(array $data): array
    {
        return $this->client->post($this->endpoint(), [
            'traffic_line_item' => $data,
        ]);
    }

    /**
     * Update a traffic line item.
     */
    public function update(int $id, array $data): array
    {
        return $this->client->put($this->endpoint() . "/{$id}", [
            'traffic_line_item' => $data,
        ]);
    }
}
