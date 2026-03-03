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
     * Find the IO for a given deal ID.
     */
    public function findByDeal(int $dealId): array
    {
        $deal = $this->client->get("/deals/{$dealId}", [], \FoundryCo\Boostr\BoostrClient::ACCEPT_DATAEXPORT);

        if (empty($deal['io']['id'])) {
            throw new \RuntimeException("No IO found for deal {$dealId}");
        }

        return $deal['io'];
    }

    /**
     * Update an IO.
     *
     * @param int $ioId The IO ID
     * @param array $data Fields to update (status, start_date, end_date, budget, etc.)
     */
    public function update(int $ioId, array $data): array
    {
        return $this->client->put("/ios/{$ioId}", [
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

    /**
     * Delete an IO.
     */
    public function delete(int $ioId): array
    {
        return $this->client->delete("/ios/{$ioId}");
    }
}
