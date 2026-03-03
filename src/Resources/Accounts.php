<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

class Accounts extends Resource
{
    protected function endpoint(): string
    {
        return '/accounts';
    }

    /**
     * Create a new account.
     */
    public function create(array $data): array
    {
        return $this->client->post($this->endpoint(), [
            'account' => $data,
        ]);
    }

    /**
     * Update an account.
     */
    public function update(int $id, array $data): array
    {
        return $this->client->put($this->endpoint() . "/{$id}", [
            'account' => $data,
        ]);
    }

    /**
     * Delete an account.
     */
    public function delete(int $id): array
    {
        return $this->client->delete($this->endpoint() . "/{$id}");
    }
}
