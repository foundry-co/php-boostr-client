<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

class Ios extends Resource
{
    protected function endpoint(): string
    {
        return '/ios';
    }

    /**
     * Update an IO via the io_details endpoint.
     *
     * @param int $ioId The IO ID
     * @param array $data Fields to update (status, start_date, end_date, budget, etc.)
     */
    public function update(int $ioId, array $data): array
    {
        return $this->client->put("/io_details/{$ioId}", [
            'id' => $ioId,
            'io' => $data,
        ]);
    }

    /**
     * Set an IO's status to Active.
     */
    public function activate(int $ioId): array
    {
        return $this->update($ioId, ['status' => 'Active']);
    }

    /**
     * Set an IO's status to Draft.
     */
    public function draft(int $ioId): array
    {
        return $this->update($ioId, ['status' => 'Draft']);
    }
}
