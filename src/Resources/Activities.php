<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

class Activities extends Resource
{
    protected function endpoint(): string
    {
        return '/activities';
    }
}
