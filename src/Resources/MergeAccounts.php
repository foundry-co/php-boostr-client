<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

use FoundryCo\Boostr\Support\PaginatedResponse;
use FoundryCo\Boostr\Support\QueryBuilder;

class MergeAccounts extends Resource
{
    protected function endpoint(): string
    {
        return '/merge_accounts';
    }

    /**
     * Merge accounts is a write-only endpoint.
     */
    public function all(array|QueryBuilder $query = []): PaginatedResponse
    {
        throw new \BadMethodCallException('Merge accounts does not support listing.');
    }

    /**
     * Merge accounts is a write-only endpoint.
     */
    public function find(int|string $id): array
    {
        throw new \BadMethodCallException('Merge accounts does not support retrieval.');
    }

    /**
     * Merge accounts together.
     *
     * @param int $retainedAccountId The account to keep
     * @param array $mergedAccountIds Account IDs to merge into the retained account
     * @param array $mergeSettings Optional merge settings
     */
    public function merge(int $retainedAccountId, array $mergedAccountIds, array $mergeSettings = []): array
    {
        $data = [
            'retained_account' => $retainedAccountId,
            'merged_accounts' => $mergedAccountIds,
        ];

        if (!empty($mergeSettings)) {
            $data['merge_settings'] = $mergeSettings;
        }

        return $this->client->post($this->endpoint(), $data);
    }
}
