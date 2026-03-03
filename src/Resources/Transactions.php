<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

class Transactions extends Resource
{
    protected function endpoint(): string
    {
        return '/transactions';
    }
}
