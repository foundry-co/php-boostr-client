<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

class Deals extends Resource
{
    protected function endpoint(): string
    {
        return '/deals';
    }
}
