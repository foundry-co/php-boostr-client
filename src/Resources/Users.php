<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

class Users extends Resource
{
    protected function endpoint(): string
    {
        return '/users';
    }

    /**
     * Create a new user.
     */
    public function create(array $data): array
    {
        return $this->httpPost($this->endpoint(), [
            'user' => $data,
        ]);
    }

    /**
     * Update a user.
     */
    public function update(int $id, array $data): array
    {
        return $this->httpPut($this->endpoint() . "/{$id}", [
            'user' => $data,
        ]);
    }
}
