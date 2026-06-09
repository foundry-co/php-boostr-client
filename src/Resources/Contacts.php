<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

class Contacts extends Resource
{
    protected function endpoint(): string
    {
        return '/contacts';
    }

    /**
     * Create a new contact.
     */
    public function create(array $data): array
    {
        return $this->httpPost($this->endpoint(), [
            'contact' => $data,
        ]);
    }

    /**
     * Update a contact.
     */
    public function update(int $id, array $data): array
    {
        return $this->httpPut($this->endpoint() . "/{$id}", [
            'contact' => $data,
        ]);
    }

    /**
     * Delete a contact.
     */
    public function delete(int $id): array
    {
        return $this->httpDelete($this->endpoint() . "/{$id}");
    }
}
