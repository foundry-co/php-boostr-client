<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

class Products extends Resource
{
    protected function endpoint(): string
    {
        return '/products';
    }
}
