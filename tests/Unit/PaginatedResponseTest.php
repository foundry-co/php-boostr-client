<?php

declare(strict_types=1);

use FoundryCo\Boostr\Support\PaginatedResponse;

describe('PaginatedResponse', function () {
    describe('basic functionality', function () {
        it('stores and retrieves data', function () {
            $data = [
                ['id' => 1, 'name' => 'Item 1'],
                ['id' => 2, 'name' => 'Item 2'],
            ];

            $response = new PaginatedResponse($data);

            expect($response->getData())->toBe($data);
            expect($response->toArray())->toBe($data);
        });

        it('stores pagination metadata', function () {
            $response = new PaginatedResponse(
                data: [],
                page: 2,
                perPage: 50,
                totalCount: 150,
            );

            expect($response->getPage())->toBe(2);
            expect($response->getPerPage())->toBe(50);
            expect($response->getTotalCount())->toBe(150);
        });

        it('returns count of items', function () {
            $data = array_fill(0, 10, ['id' => 1]);
            $response = new PaginatedResponse($data);

            expect($response)->toHaveCount(10);
            expect(count($response))->toBe(10);
        });

        it('detects empty response', function () {
            $emptyResponse = new PaginatedResponse([]);
            $nonEmptyResponse = new PaginatedResponse([['id' => 1]]);

            expect($emptyResponse->isEmpty())->toBeTrue();
            expect($nonEmptyResponse->isEmpty())->toBeFalse();
        });

        it('returns first and last items', function () {
            $data = [
                ['id' => 1, 'name' => 'First'],
                ['id' => 2, 'name' => 'Middle'],
                ['id' => 3, 'name' => 'Last'],
            ];

            $response = new PaginatedResponse($data);

            expect($response->first())->toBe(['id' => 1, 'name' => 'First']);
            expect($response->last())->toBe(['id' => 3, 'name' => 'Last']);
        });

        it('returns null for first/last on empty response', function () {
            $response = new PaginatedResponse([]);

            expect($response->first())->toBeNull();
            expect($response->last())->toBeNull();
        });
    });

    describe('pagination detection', function () {
        it('detects next page when total count is known', function () {
            $response = new PaginatedResponse(
                data: array_fill(0, 100, ['id' => 1]),
                page: 1,
                perPage: 100,
                totalCount: 250,
            );

            expect($response->hasNextPage())->toBeTrue();
        });

        it('detects no next page when on last page', function () {
            $response = new PaginatedResponse(
                data: array_fill(0, 50, ['id' => 1]),
                page: 3,
                perPage: 100,
                totalCount: 250,
            );

            expect($response->hasNextPage())->toBeFalse();
        });

        it('infers next page from result count when total unknown', function () {
            // When total count is unknown, assume there's more if we have any data.
            // This handles APIs that ignore per_page and return a fixed page size.
            $fullPage = new PaginatedResponse(
                data: array_fill(0, 100, ['id' => 1]),
                page: 1,
                perPage: 100,
            );

            $partialPage = new PaginatedResponse(
                data: array_fill(0, 50, ['id' => 1]),
                page: 1,
                perPage: 100,
            );

            $emptyPage = new PaginatedResponse(
                data: [],
                page: 2,
                perPage: 100,
            );

            expect($fullPage->hasNextPage())->toBeTrue();
            expect($partialPage->hasNextPage())->toBeTrue(); // Has data, might have more
            expect($emptyPage->hasNextPage())->toBeFalse(); // Empty means no more
        });

        it('detects previous page', function () {
            $firstPage = new PaginatedResponse(data: [], page: 1);
            $secondPage = new PaginatedResponse(data: [], page: 2);

            expect($firstPage->hasPreviousPage())->toBeFalse();
            expect($secondPage->hasPreviousPage())->toBeTrue();
        });

        it('calculates next and previous page numbers', function () {
            $response = new PaginatedResponse(data: [], page: 5);

            expect($response->getNextPage())->toBe(6);
            expect($response->getPreviousPage())->toBe(4);
        });

        it('previous page does not go below 1', function () {
            $response = new PaginatedResponse(data: [], page: 1);

            expect($response->getPreviousPage())->toBe(1);
        });

        it('calculates total pages', function () {
            $response = new PaginatedResponse(
                data: [],
                page: 1,
                perPage: 100,
                totalCount: 250,
            );

            expect($response->getTotalPages())->toBe(3);
        });

        it('returns null for total pages when count unknown', function () {
            $response = new PaginatedResponse(data: [], page: 1, perPage: 100);

            expect($response->getTotalPages())->toBeNull();
        });
    });

    describe('array access', function () {
        it('allows array access to items', function () {
            $data = [
                ['id' => 1, 'name' => 'First'],
                ['id' => 2, 'name' => 'Second'],
            ];

            $response = new PaginatedResponse($data);

            expect($response[0])->toBe(['id' => 1, 'name' => 'First']);
            expect($response[1])->toBe(['id' => 2, 'name' => 'Second']);
            expect($response[99])->toBeNull();
        });

        it('allows checking if offset exists', function () {
            $response = new PaginatedResponse([['id' => 1]]);

            expect(isset($response[0]))->toBeTrue();
            expect(isset($response[1]))->toBeFalse();
        });

        it('allows setting values', function () {
            $response = new PaginatedResponse([]);

            $response[0] = ['id' => 1];
            $response[] = ['id' => 2];

            expect($response[0])->toBe(['id' => 1]);
            expect($response[1])->toBe(['id' => 2]);
        });

        it('allows unsetting values', function () {
            $response = new PaginatedResponse([['id' => 1], ['id' => 2]]);

            unset($response[0]);

            expect(isset($response[0]))->toBeFalse();
        });
    });

    describe('iteration', function () {
        it('can be iterated with foreach', function () {
            $data = [
                ['id' => 1],
                ['id' => 2],
                ['id' => 3],
            ];

            $response = new PaginatedResponse($data);
            $ids = [];

            foreach ($response as $key => $item) {
                $ids[] = $item['id'];
            }

            expect($ids)->toBe([1, 2, 3]);
        });

        it('can be iterated multiple times', function () {
            $response = new PaginatedResponse([['id' => 1], ['id' => 2]]);

            $firstPass = [];
            foreach ($response as $item) {
                $firstPass[] = $item['id'];
            }

            $secondPass = [];
            foreach ($response as $item) {
                $secondPass[] = $item['id'];
            }

            expect($firstPass)->toBe($secondPass);
        });
    });
});
