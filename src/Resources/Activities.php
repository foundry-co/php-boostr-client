<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

class Activities extends Resource
{
    protected function endpoint(): string
    {
        return '/activities';
    }

    /**
     * Create a new activity.
     */
    public function create(array $data): array
    {
        return $this->httpPost($this->endpoint(), [
            'activity' => $data,
        ]);
    }

    /**
     * Update an activity.
     */
    public function update(int $id, array $data): array
    {
        return $this->httpPut($this->endpoint() . "/{$id}", [
            'activity' => $data,
        ]);
    }

    /**
     * Delete an activity.
     */
    public function delete(int $id): array
    {
        return $this->httpDelete($this->endpoint() . "/{$id}");
    }
}
