<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

class Agreements extends Resource
{
    protected function endpoint(): string
    {
        return '/agreements';
    }

    /**
     * Create a new agreement.
     */
    public function create(array $data): array
    {
        return $this->httpPost($this->endpoint(), [
            'agreement' => $data,
        ]);
    }

    /**
     * Update an agreement.
     */
    public function update(int $id, array $data): array
    {
        return $this->httpPut($this->endpoint() . "/{$id}", [
            'agreement' => $data,
        ]);
    }

    /**
     * Delete an agreement.
     */
    public function delete(int $id): array
    {
        return $this->httpDelete($this->endpoint() . "/{$id}");
    }
}
