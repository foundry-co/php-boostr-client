<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

class MediaPlans extends Resource
{
    protected function endpoint(): string
    {
        return '/media_plans';
    }
}
