<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

class Accounts extends Resource
{
    protected function endpoint(): string
    {
        return '/accounts';
    }
}
