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
        return $this->httpPost($this->endpoint(), [
            'account' => $data,
        ]);
    }

    /**
     * Update an account.
     */
    public function update(int $id, array $data): array
    {
        return $this->httpPut($this->endpoint() . "/{$id}", [
            'account' => $data,
        ]);
    }

    /**
     * Delete an account.
     */
    public function delete(int $id): array
    {
        return $this->httpDelete($this->endpoint() . "/{$id}");
    }
}
