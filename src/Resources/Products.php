<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

class Products extends Resource
{
    protected function endpoint(): string
    {
        return '/products';
    }

    /**
     * Update a product.
     */
    public function update(int $id, array $data): array
    {
        return $this->client->put($this->endpoint() . "/{$id}", [
            'product' => $data,
        ]);
    }
}
