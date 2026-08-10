<?php

declare(strict_types=1);

use FoundryCo\Boostr\Support\QueryBuilder;

describe('QueryBuilder', function () {
    describe('pagination', function () {
        it('sets page number', function () {
            $query = QueryBuilder::make()->page(5);

            expect($query->toArray())->toBe(['page' => 5]);
        });
    });

    describe('date filtering', function () {
        it('filters by created after date string', function () {
            $query = QueryBuilder::make()->createdAfter('2023-01-01');

            expect($query->toArray())->toBe([
                'created_at' => '2023-01-01',
                'created_at_condition' => '>=',
            ]);
        });

        it('filters by created before date string', function () {
            $query = QueryBuilder::make()->createdBefore('2023-12-31');

            expect($query->toArray())->toBe([
                'created_at' => '2023-12-31',
                'created_at_condition' => '<=',
            ]);
        });

        it('filters by created between date strings', function () {
            $query = QueryBuilder::make()->createdBetween('2023-01-01', '2023-12-31');

            expect($query->toArray())->toBe([
                'created_at_start' => '2023-01-01',
                'created_at_end' => '2023-12-31',
            ]);
        });

        it('filters by updated after date string', function () {
            $query = QueryBuilder::make()->updatedAfter('2023-06-01');

            expect($query->toArray())->toBe([
                'updated_at' => '2023-06-01',
                'updated_at_condition' => '>=',
            ]);
        });

        it('filters by updated before date string', function () {
            $query = QueryBuilder::make()->updatedBefore('2023-06-30');

            expect($query->toArray())->toBe([
                'updated_at' => '2023-06-30',
                'updated_at_condition' => '<=',
            ]);
        });

        it('filters by updated between date strings', function () {
            $query = QueryBuilder::make()->updatedBetween('2023-06-01', '2023-06-30');

            expect($query->toArray())->toBe([
                'updated_at_start' => '2023-06-01',
                'updated_at_end' => '2023-06-30',
            ]);
        });

        it('accepts DateTime objects', function () {
            $date = new DateTime('2023-03-15');
            $query = QueryBuilder::make()->createdAfter($date);

            expect($query->toArray())->toBe([
                'created_at' => '2023-03-15',
                'created_at_condition' => '>=',
            ]);
        });

        it('accepts DateTimeImmutable objects', function () {
            $date = new DateTimeImmutable('2023-07-20');
            $query = QueryBuilder::make()->updatedBefore($date);

            expect($query->toArray())->toBe([
                'updated_at' => '2023-07-20',
                'updated_at_condition' => '<=',
            ]);
        });

        it('combines multiple date filters', function () {
            $query = QueryBuilder::make()
                ->createdAfter('2023-01-01')
                ->updatedBetween('2023-06-01', '2023-06-30');

            expect($query->toArray())->toBe([
                'created_at' => '2023-01-01',
                'created_at_condition' => '>=',
                'updated_at_start' => '2023-06-01',
                'updated_at_end' => '2023-06-30',
            ]);
        });

        it('createdBefore overwrites createdAfter condition on the same key', function () {
            $query = QueryBuilder::make()
                ->createdAfter('2023-01-01')
                ->createdBefore('2023-12-31');

            expect($query->toArray())->toBe([
                'created_at' => '2023-12-31',
                'created_at_condition' => '<=',
            ]);
        });
    });

    describe('filter scope', function () {
        it('sets filter with filter()', function () {
            $query = QueryBuilder::make()->filter('all');

            expect($query->toArray())->toBe(['filter' => 'all']);
        });

        it('sets filter to all with filterAll()', function () {
            $query = QueryBuilder::make()->filterAll();

            expect($query->toArray())->toBe(['filter' => 'all']);
        });

        it('sets filter to mine with filterMine()', function () {
            $query = QueryBuilder::make()->filterMine();

            expect($query->toArray())->toBe(['filter' => 'mine']);
        });

        it('filter methods are chainable', function () {
            $query = QueryBuilder::make()
                ->filterAll()
                ->page(2);

            expect($query->toArray())->toBe([
                'filter' => 'all',
                'page' => 2,
            ]);
        });
    });

    describe('custom filters', function () {
        it('adds custom where clause', function () {
            $query = QueryBuilder::make()->where('status', 'active');

            expect($query->toArray())->toBe(['status' => 'active']);
        });

        it('allows multiple where clauses', function () {
            $query = QueryBuilder::make()
                ->where('status', 'active')
                ->where('type', 'advertiser')
                ->where('region', 'us');

            expect($query->toArray())->toBe([
                'status' => 'active',
                'type' => 'advertiser',
                'region' => 'us',
            ]);
        });

        it('overwrites existing keys', function () {
            $query = QueryBuilder::make()
                ->where('status', 'draft')
                ->where('status', 'active');

            expect($query->toArray())->toBe(['status' => 'active']);
        });
    });

    describe('query string generation', function () {
        it('generates query string', function () {
            $query = QueryBuilder::make()
                ->page(1)
                ->filter('all');

            expect($query->toQueryString())->toBe('page=1&filter=all');
        });

        it('encodes special characters', function () {
            $query = QueryBuilder::make()->where('name', 'John Doe');

            expect($query->toQueryString())->toBe('name=John+Doe');
        });

        it('returns empty string for empty query', function () {
            $query = QueryBuilder::make();

            expect($query->toQueryString())->toBe('');
        });
    });

    describe('fluent interface', function () {
        it('returns self for method chaining', function () {
            $query = QueryBuilder::make();

            expect($query->page(1))->toBeInstanceOf(QueryBuilder::class);
            expect($query->where('key', 'value'))->toBeInstanceOf(QueryBuilder::class);
            expect($query->createdAfter('2023-01-01'))->toBeInstanceOf(QueryBuilder::class);
            expect($query->filter('all'))->toBeInstanceOf(QueryBuilder::class);
        });

        it('can chain all methods', function () {
            $query = QueryBuilder::make()
                ->page(2)
                ->createdBetween('2023-01-01', '2023-12-31')
                ->updatedBetween('2023-06-01', '2023-06-30')
                ->filter('all')
                ->where('status', 'active')
                ->where('type', 'advertiser');

            expect($query->toArray())->toBe([
                'page' => 2,
                'created_at_start' => '2023-01-01',
                'created_at_end' => '2023-12-31',
                'updated_at_start' => '2023-06-01',
                'updated_at_end' => '2023-06-30',
                'filter' => 'all',
                'status' => 'active',
                'type' => 'advertiser',
            ]);
        });
    });

    describe('static factory', function () {
        it('creates new instance with make()', function () {
            $query = QueryBuilder::make();

            expect($query)->toBeInstanceOf(QueryBuilder::class);
            expect($query->toArray())->toBe([]);
        });
    });
});
