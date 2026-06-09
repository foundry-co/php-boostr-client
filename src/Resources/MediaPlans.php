<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

class MediaPlans extends Resource
{
    protected function endpoint(): string
    {
        return '/media_plans';
    }

    /**
     * Create a new media plan.
     */
    public function create(array $data): array
    {
        return $this->httpPost($this->endpoint(), [
            'media_plan' => $data,
        ]);
    }

    /**
     * Update a media plan.
     */
    public function update(int $id, array $data): array
    {
        return $this->httpPut($this->endpoint() . "/{$id}", [
            'media_plan' => $data,
        ]);
    }
}
