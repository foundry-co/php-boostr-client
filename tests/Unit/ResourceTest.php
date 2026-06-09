<?php

declare(strict_types=1);

use FoundryCo\Boostr\BoostrClient;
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
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

describe('Resource base functionality', function () {
    describe('all()', function () {
        it('returns paginated response for all items', function () {
            $responseData = [
                ['id' => 1, 'name' => 'Account 1'],
                ['id' => 2, 'name' => 'Account 2'],
            ];

            $client = createAuthenticatedClient([
                MockResponse::make($responseData, 200),
            ]);

            $result = $client->accounts()->all();

            expect($result)->toBeInstanceOf(PaginatedResponse::class);
            expect($result->getData())->toBe($responseData);
        });

        it('accepts array query parameters', function () {
            $client = createAuthenticatedClient([
                MockResponse::make([['id' => 1]], 200),
            ]);

            $result = $client->accounts()->all(['page' => 2]);

            expect($result)->toBeInstanceOf(PaginatedResponse::class);
            expect($result->getPage())->toBe(2);
        });

        it('accepts QueryBuilder', function () {
            $client = createAuthenticatedClient([
                MockResponse::make([['id' => 1]], 200),
            ]);

            $query = QueryBuilder::make()->page(3);
            $result = $client->accounts()->all($query);

            expect($result)->toBeInstanceOf(PaginatedResponse::class);
            expect($result->getPage())->toBe(3);
        });

        it('applies filter=all by default', function () {
            $mockClient = new MockClient([
                MockResponse::make([['id' => 1]], 200),
            ]);

            $client = new BoostrClient();
            $client->setToken('test-token');
            $client->withMockClient($mockClient);
            $client->accounts()->all();

            $psrRequest = $mockClient->getLastResponse()->getPsrRequest();
            parse_str($psrRequest->getUri()->getQuery(), $query);
            expect($query)->toHaveKey('filter');
            expect($query['filter'])->toBe('all');
        });

        it('allows overriding the default filter', function () {
            $mockClient = new MockClient([
                MockResponse::make([['id' => 1]], 200),
            ]);

            $client = new BoostrClient();
            $client->setToken('test-token');
            $client->withMockClient($mockClient);
            $client->accounts()->all(['filter' => 'mine']);

            $psrRequest = $mockClient->getLastResponse()->getPsrRequest();
            parse_str($psrRequest->getUri()->getQuery(), $query);
            expect($query['filter'])->toBe('mine');
        });
    });

    describe('find()', function () {
        it('returns single item by ID', function () {
            $accountData = ['id' => 123, 'name' => 'Test Account'];

            $client = createAuthenticatedClient([
                MockResponse::make($accountData, 200),
            ]);

            $result = $client->accounts()->find(123);

            expect($result)->toBe($accountData);
        });
    });

    describe('query()', function () {
        it('returns new QueryBuilder instance', function () {
            $client = new BoostrClient();
            $query = $client->accounts()->query();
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
            MockResponse::make($activitiesData, 200),
        ]);

        $result = $client->activities()->all();

        expect($result->getData())->toBe($activitiesData);
    });

    it('fetches single activity', function () {
        $activityData = ['id' => 1, 'activity_type_name' => 'Call'];

        $client = createAuthenticatedClient([
            MockResponse::make($activityData, 200),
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
            MockResponse::make($contentFeesData, 200),
        ]);

        $result = $client->contentFees()->forIo(100);

        expect($result)->toBeInstanceOf(PaginatedResponse::class);
        expect($result->getData())->toBe($contentFeesData);
    });

    it('fetches single content fee for IO', function () {
        $contentFeeData = ['id' => 1, 'io_id' => 100, 'budget' => 5000];

        $client = createAuthenticatedClient([
            MockResponse::make($contentFeeData, 200),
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
            MockResponse::make($dealProductsData, 200),
        ]);

        $result = $client->dealProducts()->forDeal(50);

        expect($result)->toBeInstanceOf(PaginatedResponse::class);
        expect($result->getData())->toBe($dealProductsData);
    });

    it('fetches single deal product', function () {
        $dealProductData = ['id' => 1, 'deal_id' => 50, 'product_name' => 'Display'];

        $client = createAuthenticatedClient([
            MockResponse::make($dealProductData, 200),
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
            MockResponse::make($lineItemsData, 200),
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
            MockResponse::make($lineItemsData, 200),
        ]);

        $result = $client->ioLineItems()->forIo(100);

        expect($result)->toBeInstanceOf(PaginatedResponse::class);
    });

    it('fetches single line item for IO', function () {
        $lineItemData = ['id' => 1, 'line_name' => 'Q1 Sponsorship'];

        $client = createAuthenticatedClient([
            MockResponse::make($lineItemData, 200),
        ]);

        $result = $client->ioLineItems()->findForIo(100, 1);

        expect($result)->toBe($lineItemData);
    });
});

describe('ItemizedCosts resource', function () {
    it('throws exception for global all()', function () {
        $client = new BoostrClient();

        expect(fn () => $client->itemizedCosts()->all())
            ->toThrow(BadMethodCallException::class);
    });

    it('throws exception for global find()', function () {
        $client = new BoostrClient();

        expect(fn () => $client->itemizedCosts()->find(1))
            ->toThrow(BadMethodCallException::class);
    });

    it('fetches itemized costs for line item', function () {
        $costsData = [
            ['id' => 1, 'description' => 'Production'],
        ];

        $client = createAuthenticatedClient([
            MockResponse::make($costsData, 200),
        ]);

        $result = $client->itemizedCosts()->forLineItem(100, 50);

        expect($result)->toBeInstanceOf(PaginatedResponse::class);
    });
});

describe('MediaPlanLineItems resource', function () {
    it('throws exception for global all()', function () {
        $client = new BoostrClient();

        expect(fn () => $client->mediaPlanLineItems()->all())
            ->toThrow(BadMethodCallException::class);
    });

    it('fetches line items for media plan', function () {
        $lineItemsData = [
            ['id' => 1, 'name' => 'Display Line'],
        ];

        $client = createAuthenticatedClient([
            MockResponse::make($lineItemsData, 200),
        ]);

        $result = $client->mediaPlanLineItems()->forMediaPlan(100);

        expect($result)->toBeInstanceOf(PaginatedResponse::class);
    });
});

describe('PmpItems resource', function () {
    it('throws exception for global all()', function () {
        $client = new BoostrClient();

        expect(fn () => $client->pmpItems()->all())
            ->toThrow(BadMethodCallException::class);
    });

    it('fetches items for PMP', function () {
        $pmpItemsData = [
            ['pmp_item_id' => 1, 'pmp_type' => 'Guaranteed'],
        ];

        $client = createAuthenticatedClient([
            MockResponse::make($pmpItemsData, 200),
        ]);

        $result = $client->pmpItems()->forPmp(100);

        expect($result)->toBeInstanceOf(PaginatedResponse::class);
    });
});

describe('PmpItemDailyActuals resource', function () {
    it('throws exception for global all()', function () {
        $client = new BoostrClient();

        expect(fn () => $client->pmpItemDailyActuals()->all())
            ->toThrow(BadMethodCallException::class);
    });

    it('fetches daily actuals for PMP item', function () {
        $actualsData = [
            ['id' => 1, 'date' => '2023-01-01', 'impressions' => 10000],
        ];

        $client = createAuthenticatedClient([
            MockResponse::make($actualsData, 200),
        ]);

        $result = $client->pmpItemDailyActuals()->forPmpItem(100, 50);

        expect($result)->toBeInstanceOf(PaginatedResponse::class);
    });
});

describe('Resources without individual retrieval', function () {
    it('ActivityTypes throws exception for find()', function () {
        $client = new BoostrClient();

        expect(fn () => $client->activityTypes()->find(1))
            ->toThrow(BadMethodCallException::class);
    });

    it('AgreementStatuses throws exception for find()', function () {
        $client = new BoostrClient();

        expect(fn () => $client->agreementStatuses()->find(1))
            ->toThrow(BadMethodCallException::class);
    });

    it('AgreementTypes throws exception for find()', function () {
        $client = new BoostrClient();

        expect(fn () => $client->agreementTypes()->find(1))
            ->toThrow(BadMethodCallException::class);
    });

    it('TrafficLineItems throws exception for find()', function () {
        $client = new BoostrClient();

        expect(fn () => $client->trafficLineItems()->find(1))
            ->toThrow(BadMethodCallException::class);
    });
});
