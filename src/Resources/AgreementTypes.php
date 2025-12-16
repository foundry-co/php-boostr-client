<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

class AgreementTypes extends Resource
{
    protected function endpoint(): string
    {
        return '/agreement_types';
    }

    /**
     * Agreement types only supports listing, not individual retrieval.
     */
    public function find(int|string $id): array
    {
        throw new \BadMethodCallException('Agreement types do not support individual retrieval.');
    }
}
