<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Support;

use DateTimeInterface;

class QueryBuilder
{
    protected array $params = [];

    public function page(int $page): self
    {
        $this->params['page'] = $page;

        return $this;
    }

    public function perPage(int $perPage): self
    {
        $this->params['per_page'] = $perPage;

        return $this;
    }

    public function createdAfter(DateTimeInterface|string $date): self
    {
        $this->params['created_start'] = $this->formatDate($date);

        return $this;
    }

    public function createdBefore(DateTimeInterface|string $date): self
    {
        $this->params['created_end'] = $this->formatDate($date);

        return $this;
    }

    public function updatedAfter(DateTimeInterface|string $date): self
    {
        $this->params['updated_start'] = $this->formatDate($date);

        return $this;
    }

    public function updatedBefore(DateTimeInterface|string $date): self
    {
        $this->params['updated_end'] = $this->formatDate($date);

        return $this;
    }

    public function where(string $key, mixed $value): self
    {
        $this->params[$key] = $value;

        return $this;
    }

    public function filter(string $filter): self
    {
        $this->params['filter'] = $filter;

        return $this;
    }

    public function filterAll(): self
    {
        return $this->filter('all');
    }

    public function filterMine(): self
    {
        return $this->filter('mine');
    }

    public function toArray(): array
    {
        return $this->params;
    }

    public function toQueryString(): string
    {
        return http_build_query($this->params);
    }

    protected function formatDate(DateTimeInterface|string $date): string
    {
        if ($date instanceof DateTimeInterface) {
            return $date->format('Y-m-d');
        }

        return $date;
    }

    public static function make(): self
    {
        return new self();
    }
}
