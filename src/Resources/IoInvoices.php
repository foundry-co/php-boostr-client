<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

class IoInvoices extends Resource
{
    protected function endpoint(): string
    {
        return '/io_invoices';
    }

    /**
     * IO invoices are read-only (list only).
     */
    public function find(int|string $id): array
    {
        throw new \BadMethodCallException('IO invoices do not support individual retrieval.');
    }
}
