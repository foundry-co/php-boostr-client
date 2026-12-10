<?php

declare(strict_types=1);

use FoundryCo\Boostr\Resources\Accounts;
use FoundryCo\Boostr\Resources\Activities;
use FoundryCo\Boostr\Resources\ContentFees;
use FoundryCo\Boostr\Resources\DealProducts;
use FoundryCo\Boostr\Resources\DisplayLineItems;
use FoundryCo\Boostr\Resources\IoLineItems;
use FoundryCo\Boostr\Resources\ItemizedCosts;
use FoundryCo\Boostr\Resources\MediaPlanLineItems;
use FoundryCo\Boostr\Resources\PmpItemDailyActuals;
use FoundryCo\Boostr\Resources\PmpItems;
use FoundryCo\Boostr\Support\PaginatedResponse;
use FoundryCo\Boostr\Support\QueryBuilder;

describe('Resource base functionality', function () {
    describe('all()', function () {
        it('returns paginated response for all items', function () {
            $responseData = [
                ['id' => 1, 'name' => 'Account 1'],
                ['id' => 2, 'name' => 'Account 2'],
            ];

            $client = createAuthenticatedClient([
                createJsonResponse($responseData),
            ]);

            $result = $client->accounts()->all();

            expect($result)->toBeInstanceOf(PaginatedResponse::class);
            expect($result->getData())->toBe($responseData);
        });

        it('accepts array query parameters', function () {
            $client = createAuthenticatedClient([
                createJsonResponse([['id' => 1]]),
            ]);

            $result = $client->accounts()->all(['page' => 2]);

            expect($result)->toBeInstanceOf(PaginatedResponse::class);
            expect($result->getPage())->toBe(2);
        });

        it('accepts QueryBuilder', function () {
            $client = createAuthenticatedClient([
                createJsonResponse([['id' => 1]]),
            ]);

            $query = QueryBuilder::make()->page(3);
            $result = $client->accounts()->all($query);

            expect($result)->toBeInstanceOf(PaginatedResponse::class);
            expect($result->getPage())->toBe(3);
        });

        it('applies filter=all by default', function () {
            $history = [];
            $httpClient = createMockHttpClientWithHistory([
                createJsonResponse([['id' => 1]]),
            ], $history);

            $client = new \FoundryCo\Boostr\BoostrClient(httpClient: $httpClient);
            $client->setToken('test-token');
            $client->accounts()->all();

            expect($history)->toHaveCount(1);
            $request = $history[0]['request'];
            parse_str($request->getUri()->getQuery(), $query);
            expect($query)->toHaveKey('filter');
            expect($query['filter'])->toBe('all');
        });

        it('allows overriding the default filter', function () {
            $history = [];
            $httpClient = createMockHttpClientWithHistory([
                createJsonResponse([['id' => 1]]),
            ], $history);

            $client = new \FoundryCo\Boostr\BoostrClient(httpClient: $httpClient);
            $client->setToken('test-token');
            $client->accounts()->all(['filter' => 'mine']);

            expect($history)->toHaveCount(1);
            $request = $history[0]['request'];
            parse_str($request->getUri()->getQuery(), $query);
            expect($query['filter'])->toBe('mine');
        });
    });

    describe('find()', function () {
        it('returns single item by ID', function () {
            $accountData = ['id' => 123, 'name' => 'Test Account'];

            $client = createAuthenticatedClient([
                createJsonResponse($accountData),
            ]);

            $result = $client->accounts()->find(123);

            expect($result)->toBe($accountData);
        });
    });

    describe('query()', function () {
        it('returns new QueryBuilder instance', function () {
            $client = createAuthenticatedClient([]);
            $accounts = $client->accounts();

            $query = $accounts->query();

            expect($query)->toBeInstanceOf(QueryBuilder::class);
        });
    });
});

describe('Activities resource', function () {
    it('fetches all activities', function () {
        $activitiesData = [
            ['id' => 1, 'activity_type_name' => 'Call'],
            ['id' => 2, 'activity_type_name' => 'Meeting'],
        ];

        $client = createAuthenticatedClient([
            createJsonResponse($activitiesData),
        ]);

        $result = $client->activities()->all();

        expect($result->getData())->toBe($activitiesData);
    });

    it('fetches single activity', function () {
        $activityData = ['id' => 1, 'activity_type_name' => 'Call'];

        $client = createAuthenticatedClient([
            createJsonResponse($activityData),
        ]);

        $result = $client->activities()->find(1);

        expect($result)->toBe($activityData);
    });
});

describe('ContentFees resource', function () {
    it('fetches content fees for IO', function () {
        $contentFeesData = [
            ['id' => 1, 'io_id' => 100, 'budget' => 5000],
        ];

        $client = createAuthenticatedClient([
            createJsonResponse($contentFeesData),
        ]);

        $result = $client->contentFees()->forIo(100);

        expect($result)->toBeInstanceOf(PaginatedResponse::class);
        expect($result->getData())->toBe($contentFeesData);
    });

    it('fetches single content fee for IO', function () {
        $contentFeeData = ['id' => 1, 'io_id' => 100, 'budget' => 5000];

        $client = createAuthenticatedClient([
            createJsonResponse($contentFeeData),
        ]);

        $result = $client->contentFees()->findForIo(100, 1);

        expect($result)->toBe($contentFeeData);
    });
});

describe('DealProducts resource', function () {
    it('fetches deal products for deal', function () {
        $dealProductsData = [
            ['id' => 1, 'deal_id' => 50, 'product_name' => 'Display'],
        ];

        $client = createAuthenticatedClient([
            createJsonResponse($dealProductsData),
        ]);

        $result = $client->dealProducts()->forDeal(50);

        expect($result)->toBeInstanceOf(PaginatedResponse::class);
        expect($result->getData())->toBe($dealProductsData);
    });

    it('fetches single deal product', function () {
        $dealProductData = ['id' => 1, 'deal_id' => 50, 'product_name' => 'Display'];

        $client = createAuthenticatedClient([
            createJsonResponse($dealProductData),
        ]);

        $result = $client->dealProducts()->findForDeal(50, 1);

        expect($result)->toBe($dealProductData);
    });
});

describe('DisplayLineItems resource', function () {
    it('fetches display line items for IO', function () {
        $lineItemsData = [
            ['id' => 1, 'io_id' => 100, 'product_name' => 'Banner'],
        ];

        $client = createAuthenticatedClient([
            createJsonResponse($lineItemsData),
        ]);

        $result = $client->displayLineItems()->forIo(100);

        expect($result)->toBeInstanceOf(PaginatedResponse::class);
    });
});

describe('IoLineItems resource', function () {
    it('fetches line items for IO', function () {
        $lineItemsData = [
            ['id' => 1, 'line_name' => 'Q1 Sponsorship'],
        ];

        $client = createAuthenticatedClient([
            createJsonResponse($lineItemsData),
        ]);

        $result = $client->ioLineItems()->forIo(100);

        expect($result)->toBeInstanceOf(PaginatedResponse::class);
    });

    it('fetches single line item for IO', function () {
        $lineItemData = ['id' => 1, 'line_name' => 'Q1 Sponsorship'];

        $client = createAuthenticatedClient([
            createJsonResponse($lineItemData),
        ]);

        $result = $client->ioLineItems()->findForIo(100, 1);

        expect($result)->toBe($lineItemData);
    });
});

describe('ItemizedCosts resource', function () {
    it('throws exception for global all()', function () {
        $client = createAuthenticatedClient([]);

        expect(fn () => $client->itemizedCosts()->all())
            ->toThrow(BadMethodCallException::class);
    });

    it('throws exception for global find()', function () {
        $client = createAuthenticatedClient([]);

        expect(fn () => $client->itemizedCosts()->find(1))
            ->toThrow(BadMethodCallException::class);
    });

    it('fetches itemized costs for line item', function () {
        $costsData = [
            ['id' => 1, 'description' => 'Production'],
        ];

        $client = createAuthenticatedClient([
            createJsonResponse($costsData),
        ]);

        $result = $client->itemizedCosts()->forLineItem(100, 50);

        expect($result)->toBeInstanceOf(PaginatedResponse::class);
    });
});

describe('MediaPlanLineItems resource', function () {
    describe('removeFromMediaPlan()', function () {
        it('posts to the internal remove endpoint with Accept: application/json', function () {
            $history = [];
            $httpClient = createMockHttpClientWithHistory([
                new \GuzzleHttp\Psr7\Response(200, ['Content-Type' => 'application/json'], '"ok"'),
            ], $history);

            $client = new \FoundryCo\Boostr\BoostrClient(httpClient: $httpClient);
            $client->setToken('test-token');
            $result = $client->mediaPlanLineItems()->removeFromMediaPlan(46044, [320813]);

            expect($result)->toBe(['result' => 'ok']);
            expect($history)->toHaveCount(1);
            $request = $history[0]['request'];
            expect($request->getMethod())->toBe('POST');
            expect($request->getUri()->getPath())->toBe('/api/media_plans/remove_package_and_lines');
            expect($request->getHeaderLine('Accept'))->toBe('application/json');
            expect($request->getHeaderLine('Authorization'))->toBe('Bearer test-token');
            expect(json_decode((string) $request->getBody(), true))->toBe([
                'package_ids' => [],
                'line_item_ids' => [320813],
                'id' => 46044,
            ]);
        });

        it('passes package ids through', function () {
            $history = [];
            $httpClient = createMockHttpClientWithHistory([
                new \GuzzleHttp\Psr7\Response(200, [], '"ok"'),
            ], $history);

            $client = new \FoundryCo\Boostr\BoostrClient(httpClient: $httpClient);
            $client->setToken('test-token');
            $client->mediaPlanLineItems()->removeFromMediaPlan(1, [2, 3], [9]);

            expect(json_decode((string) $history[0]['request']->getBody(), true)['package_ids'])->toBe([9]);
        });

        it('throws ApiException on 404', function () {
            $client = createAuthenticatedClient([
                createJsonResponse(['error' => 'Route not found'], 404),
            ]);

            expect(fn () => $client->mediaPlanLineItems()->removeFromMediaPlan(46044, [320813]))
                ->toThrow(\FoundryCo\Boostr\Exceptions\ApiException::class);
        });
    });

    it('throws exception for global all()', function () {
        $client = createAuthenticatedClient([]);

        expect(fn () => $client->mediaPlanLineItems()->all())
            ->toThrow(BadMethodCallException::class);
    });

    it('fetches line items for media plan', function () {
        $lineItemsData = [
            ['id' => 1, 'name' => 'Display Line'],
        ];

        $client = createAuthenticatedClient([
            createJsonResponse($lineItemsData),
        ]);

        $result = $client->mediaPlanLineItems()->forMediaPlan(100);

        expect($result)->toBeInstanceOf(PaginatedResponse::class);
    });
});

describe('PmpItems resource', function () {
    it('throws exception for global all()', function () {
        $client = createAuthenticatedClient([]);

        expect(fn () => $client->pmpItems()->all())
            ->toThrow(BadMethodCallException::class);
    });

    it('fetches items for PMP', function () {
        $pmpItemsData = [
            ['pmp_item_id' => 1, 'pmp_type' => 'Guaranteed'],
        ];

        $client = createAuthenticatedClient([
            createJsonResponse($pmpItemsData),
        ]);

        $result = $client->pmpItems()->forPmp(100);

        expect($result)->toBeInstanceOf(PaginatedResponse::class);
    });
});

describe('PmpItemDailyActuals resource', function () {
    it('throws exception for global all()', function () {
        $client = createAuthenticatedClient([]);

        expect(fn () => $client->pmpItemDailyActuals()->all())
            ->toThrow(BadMethodCallException::class);
    });

    it('fetches daily actuals for PMP item', function () {
        $actualsData = [
            ['id' => 1, 'date' => '2023-01-01', 'impressions' => 10000],
        ];

        $client = createAuthenticatedClient([
            createJsonResponse($actualsData),
        ]);

        $result = $client->pmpItemDailyActuals()->forPmpItem(100, 50);

        expect($result)->toBeInstanceOf(PaginatedResponse::class);
    });
});

describe('Resources without individual retrieval', function () {
    it('ActivityTypes throws exception for find()', function () {
        $client = createAuthenticatedClient([]);

        expect(fn () => $client->activityTypes()->find(1))
            ->toThrow(BadMethodCallException::class);
    });

    it('AgreementStatuses throws exception for find()', function () {
        $client = createAuthenticatedClient([]);

        expect(fn () => $client->agreementStatuses()->find(1))
            ->toThrow(BadMethodCallException::class);
    });

    it('AgreementTypes throws exception for find()', function () {
        $client = createAuthenticatedClient([]);

        expect(fn () => $client->agreementTypes()->find(1))
            ->toThrow(BadMethodCallException::class);
    });

    it('TrafficLineItems throws exception for find()', function () {
        $client = createAuthenticatedClient([]);

        expect(fn () => $client->trafficLineItems()->find(1))
            ->toThrow(BadMethodCallException::class);
    });
});
