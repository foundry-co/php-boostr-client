<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

class Deals extends Resource
{
    protected function endpoint(): string
    {
        return '/deals';
    }

    /**
     * Create a new deal.
     */
    public function create(array $data): array
    {
        return $this->httpPost($this->endpoint(), [
            'deal' => $data,
        ]);
    }

    /**
     * Update a deal.
     */
    public function update(int $id, array $data): array
    {
        return $this->httpPut($this->endpoint() . "/{$id}", [
            'deal' => $data,
        ]);
    }

    /**
     * Delete a deal.
     */
    public function delete(int $id): array
    {
        return $this->httpDelete($this->endpoint() . "/{$id}");
    }
}
