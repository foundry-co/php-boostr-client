<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

class AgreementStatuses extends Resource
{
    protected function endpoint(): string
    {
        return '/agreement_statuses';
    }

    /**
     * Agreement statuses only supports listing, not individual retrieval.
     */
    public function find(int|string $id): array
    {
        throw new \BadMethodCallException('Agreement statuses do not support individual retrieval.');
    }
}
