<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

class Leads extends Resource
{
    protected function endpoint(): string
    {
        return '/leads';
    }

    /**
     * Create a new lead.
     */
    public function create(array $data): array
    {
        return $this->httpPost($this->endpoint(), [
            'lead' => $data,
        ]);
    }

    /**
     * Update a lead.
     */
    public function update(int $id, array $data): array
    {
        return $this->httpPut($this->endpoint() . "/{$id}", [
            'lead' => $data,
        ]);
    }

    /**
     * Delete a lead.
     */
    public function delete(int $id): array
    {
        return $this->httpDelete($this->endpoint() . "/{$id}");
    }
}
