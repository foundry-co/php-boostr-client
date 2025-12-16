<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

class RateCards extends Resource
{
    protected function endpoint(): string
    {
        return '/rate_cards';
    }
}
