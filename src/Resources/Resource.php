<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

use FoundryCo\Boostr\BoostrClient;
use FoundryCo\Boostr\Support\PaginatedResponse;
use FoundryCo\Boostr\Support\QueryBuilder;

abstract class Resource
{
    public function __construct(
        protected BoostrClient $client,
    ) {
    }

    /**
     * Get the base endpoint for this resource.
     */
    abstract protected function endpoint(): string;

    /**
     * Get the default query parameters for this resource.
     */
    protected function defaultParams(): array
    {
        return ['filter' => 'all'];
    }

    /**
     * Get all items with optional filtering.
     */
    public function all(array|QueryBuilder $query = []): PaginatedResponse
    {
        $params = $query instanceof QueryBuilder ? $query->toArray() : $query;
        $params = array_merge($this->defaultParams(), $params);
        $page = $params['page'] ?? 1;
        $perPage = $params['per_page'] ?? 1000;

        $response = $this->client->get($this->endpoint(), $params);

        return new PaginatedResponse(
            data: $response,
            page: $page,
            perPage: $perPage,
        );
    }

    /**
     * Get a single item by ID.
     */
    public function find(int|string $id): array
    {
        return $this->client->get($this->endpoint() . '/' . $id);
    }

    /**
     * Create a new query builder instance.
     */
    public function query(): QueryBuilder
    {
        return new QueryBuilder();
    }

    /**
     * Paginate through all results.
     *
     * @return \Generator<PaginatedResponse>
     */
    public function paginate(array|QueryBuilder $query = [], int $perPage = 1000): \Generator
    {
        $params = $query instanceof QueryBuilder ? $query->toArray() : $query;
        $params['per_page'] = $perPage;
        $page = 1;

        do {
            $params['page'] = $page;
            $response = $this->all($params);

            yield $response;

            $page++;
        } while ($response->hasNextPage());
    }

    /**
     * Get all items across all pages.
     */
    public function allPages(array|QueryBuilder $query = [], int $perPage = 1000): array
    {
        $allItems = [];

        foreach ($this->paginate($query, $perPage) as $page) {
            $allItems = array_merge($allItems, $page->toArray());
        }

        return $allItems;
    }
}
