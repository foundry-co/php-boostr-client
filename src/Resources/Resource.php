<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Resources;

use FoundryCo\Boostr\BoostrConnector;
use FoundryCo\Boostr\Requests\DeleteRequest;
use FoundryCo\Boostr\Requests\GetRequest;
use FoundryCo\Boostr\Requests\PatchRequest;
use FoundryCo\Boostr\Requests\PostRequest;
use FoundryCo\Boostr\Requests\PutRequest;
use FoundryCo\Boostr\Support\PaginatedResponse;
use FoundryCo\Boostr\Support\QueryBuilder;

abstract class Resource
{
    public function __construct(
        protected BoostrConnector $client,
    ) {
    }

    abstract protected function endpoint(): string;

    protected function defaultParams(): array
    {
        return ['filter' => 'all'];
    }

    public function all(array|QueryBuilder $query = []): PaginatedResponse
    {
        $params = $query instanceof QueryBuilder ? $query->toArray() : $query;
        $params = array_merge($this->defaultParams(), $params);
        $page = $params['page'] ?? 1;

        $data = $this->httpGet($this->endpoint(), $params);

        return new PaginatedResponse(data: $data, page: $page);
    }

    public function find(int|string $id): array
    {
        return $this->httpGet($this->endpoint() . '/' . $id);
    }

    public function query(): QueryBuilder
    {
        return new QueryBuilder();
    }

    /**
     * @return \Generator<int, array>
     */
    public function paginate(array|QueryBuilder $query = []): \Generator
    {
        $params = $query instanceof QueryBuilder ? $query->toArray() : $query;
        $page = 1;

        do {
            $params['page'] = $page;
            $response = $this->all($params);

            foreach ($response as $item) {
                yield $item;
            }

            $page++;
        } while ($response->hasNextPage());
    }

    public function allPages(array|QueryBuilder $query = []): array
    {
        return iterator_to_array($this->paginate($query));
    }

    // HTTP helpers

    protected function httpGet(string $endpoint, array $query = [], ?string $accept = null): array
    {
        return $this->client->send(new GetRequest($endpoint, $query, $accept))->json() ?? [];
    }

    protected function httpPost(string $endpoint, array $data = []): array
    {
        return $this->client->send(new PostRequest($endpoint, $data))->json() ?? [];
    }

    protected function httpPut(string $endpoint, array $data = []): array
    {
        return $this->client->send(new PutRequest($endpoint, $data))->json() ?? [];
    }

    protected function httpPatch(string $endpoint, array $data = []): array
    {
        return $this->client->send(new PatchRequest($endpoint, $data))->json() ?? [];
    }

    protected function httpDelete(string $endpoint, array $data = []): array
    {
        return $this->client->send(new DeleteRequest($endpoint, $data))->json() ?? [];
    }
}
