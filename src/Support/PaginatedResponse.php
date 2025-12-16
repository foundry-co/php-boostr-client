<?php

declare(strict_types=1);

namespace FoundryCo\Boostr\Support;

use ArrayAccess;
use Countable;
use Iterator;

/**
 * @implements ArrayAccess<int, array>
 * @implements Iterator<int, array>
 */
class PaginatedResponse implements ArrayAccess, Countable, Iterator
{
    private int $position = 0;

    public function __construct(
        protected array $data,
        protected int $page = 1,
        protected int $perPage = 1000,
        protected ?int $totalCount = null,
    ) {
    }

    public function getData(): array
    {
        return $this->data;
    }

    public function getPage(): int
    {
        return $this->page;
    }

    public function getPerPage(): int
    {
        return $this->perPage;
    }

    public function getTotalCount(): ?int
    {
        return $this->totalCount;
    }

    public function hasNextPage(): bool
    {
        if ($this->totalCount !== null) {
            return ($this->page * $this->perPage) < $this->totalCount;
        }

        // When total count is unknown, assume there's more if we got any results.
        // This handles APIs that ignore per_page and return a fixed page size.
        // The pagination loop will stop when it receives an empty page.
        return count($this->data) > 0;
    }

    public function hasPreviousPage(): bool
    {
        return $this->page > 1;
    }

    public function getNextPage(): int
    {
        return $this->page + 1;
    }

    public function getPreviousPage(): int
    {
        return max(1, $this->page - 1);
    }

    public function getTotalPages(): ?int
    {
        if ($this->totalCount === null) {
            return null;
        }

        return (int) ceil($this->totalCount / $this->perPage);
    }

    public function isEmpty(): bool
    {
        return count($this->data) === 0;
    }

    public function first(): ?array
    {
        return $this->data[0] ?? null;
    }

    public function last(): ?array
    {
        return $this->data[count($this->data) - 1] ?? null;
    }

    public function toArray(): array
    {
        return $this->data;
    }

    // Countable implementation
    public function count(): int
    {
        return count($this->data);
    }

    // ArrayAccess implementation
    public function offsetExists(mixed $offset): bool
    {
        return isset($this->data[$offset]);
    }

    public function offsetGet(mixed $offset): mixed
    {
        return $this->data[$offset] ?? null;
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        if ($offset === null) {
            $this->data[] = $value;
        } else {
            $this->data[$offset] = $value;
        }
    }

    public function offsetUnset(mixed $offset): void
    {
        unset($this->data[$offset]);
    }

    // Iterator implementation
    public function current(): mixed
    {
        return $this->data[$this->position];
    }

    public function key(): int
    {
        return $this->position;
    }

    public function next(): void
    {
        $this->position++;
    }

    public function rewind(): void
    {
        $this->position = 0;
    }

    public function valid(): bool
    {
        return isset($this->data[$this->position]);
    }
}
