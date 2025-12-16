<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

class Quotas extends Resource
{
    protected function endpoint(): string
    {
        return '/quotas';
    }
}
