<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

class Agreements extends Resource
{
    protected function endpoint(): string
    {
        return '/agreements';
    }
}
