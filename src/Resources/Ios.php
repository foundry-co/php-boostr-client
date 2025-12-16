<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

class Ios extends Resource
{
    protected function endpoint(): string
    {
        return '/ios';
    }
}
