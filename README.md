# Boostr API PHP Client

A PHP client library for the Boostr API.

## Requirements

- PHP 8.1+
- Guzzle HTTP client

## Installation

```bash
composer require foundryco/boostr
```

## Basic Usage

```php
use FoundryCo\Boostr\BoostrClient;

$client = new BoostrClient();

// Authenticate with email and password
$client->authenticate('user@example.com', 'password');

// Or set an existing token directly
$client->setToken('your-jwt-token');

// Fetch resources
$accounts = $client->accounts()->all();
$account = $client->accounts()->find(123);
```

## Authentication

The Boostr API uses JWT token authentication. You can authenticate using your email and password:

```php
$client = new BoostrClient();
$client->authenticate('user@example.com', 'password');

// Check if authenticated
if ($client->isAuthenticated()) {
    // Make API calls
}
```

Or if you already have a token:

```php
$client->setToken('existing-jwt-token');
```

## Querying Resources

### Basic Queries

```php
// Get all accounts
$accounts = $client->accounts()->all();

// Get a single account by ID
$account = $client->accounts()->find(123);

// Pass query parameters as array
$accounts = $client->accounts()->all([
    'page' => 2,
    'per_page' => 50,
]);
```

### Using QueryBuilder

The QueryBuilder provides a fluent interface for building queries:

```php
use FoundryCo\Boostr\Support\QueryBuilder;

$query = QueryBuilder::make()
    ->page(2)
    ->perPage(100)
    ->createdAfter('2023-01-01')
    ->createdBefore('2023-12-31')
    ->updatedAfter('2023-06-01')
    ->where('status', 'active');

$accounts = $client->accounts()->all($query);
```

#### Available QueryBuilder Methods

- `page(int $page)` - Set page number
- `perPage(int $perPage)` - Set results per page (max 1000)
- `createdAfter(string|DateTimeInterface $date)` - Filter by created_at >= date
- `createdBefore(string|DateTimeInterface $date)` - Filter by created_at <= date
- `updatedAfter(string|DateTimeInterface $date)` - Filter by updated_at >= date
- `updatedBefore(string|DateTimeInterface $date)` - Filter by updated_at <= date
- `where(string $key, mixed $value)` - Add custom filter parameter

## Pagination

API responses are wrapped in a `PaginatedResponse` object:

```php
$response = $client->accounts()->all();

// Get the data
$data = $response->getData();
$data = $response->toArray();

// Pagination info
$page = $response->getPage();
$perPage = $response->getPerPage();
$totalCount = $response->getTotalCount();
$totalPages = $response->getTotalPages();

// Navigation
$hasNext = $response->hasNextPage();
$hasPrev = $response->hasPreviousPage();
$nextPage = $response->getNextPage();
$prevPage = $response->getPreviousPage();

// Convenience methods
$first = $response->first();
$last = $response->last();
$isEmpty = $response->isEmpty();
$count = count($response);

// Array access
$item = $response[0];

// Iteration
foreach ($response as $account) {
    echo $account['name'];
}
```

### Fetching All Pages

To automatically paginate through all results:

```php
// Returns a Generator for memory efficiency
foreach ($client->accounts()->paginate() as $account) {
    echo $account['name'];
}

// Or get all results as an array
$allAccounts = $client->accounts()->allPages();
```

## Available Resources

### Standard Resources

These resources support `all()` and `find()` methods:

```php
$client->accounts()->all();
$client->accounts()->find($id);

$client->activities()->all();
$client->activities()->find($id);

$client->contacts()->all();
$client->contacts()->find($id);

$client->contracts()->all();
$client->contracts()->find($id);

$client->deals()->all();
$client->deals()->find($id);

$client->ios()->all();
$client->ios()->find($id);

$client->leads()->all();
$client->leads()->find($id);

$client->mediaPlans()->all();
$client->mediaPlans()->find($id);

$client->pmps()->all();
$client->pmps()->find($id);

$client->products()->all();
$client->products()->find($id);

$client->quotas()->all();
$client->quotas()->find($id);

$client->rateCards()->all();
$client->rateCards()->find($id);

$client->agreements()->all();
$client->agreements()->find($id);

$client->stages()->all();
$client->stages()->find($id);

$client->teams()->all();
$client->teams()->find($id);

$client->users()->all();
$client->users()->find($id);
```

### List-Only Resources

These resources only support listing (no individual retrieval):

```php
$client->activityTypes()->all();
$client->agreementStatuses()->all();
$client->agreementTypes()->all();
$client->trafficLineItems()->all();
```

### Nested Resources

Some resources are accessed through parent resources:

```php
// Content Fees for an IO
$client->contentFees()->forIo($ioId);
$client->contentFees()->findForIo($ioId, $contentFeeId);

// Deal Products for a Deal
$client->dealProducts()->forDeal($dealId);
$client->dealProducts()->findForDeal($dealId, $dealProductId);

// Display Line Items for an IO
$client->displayLineItems()->forIo($ioId);
$client->displayLineItems()->findForIo($ioId, $lineItemId);

// IO Line Items for an IO
$client->ioLineItems()->forIo($ioId);
$client->ioLineItems()->findForIo($ioId, $lineItemId);

// Itemized Costs for a Line Item
$client->itemizedCosts()->forLineItem($ioId, $lineItemId);
$client->itemizedCosts()->findForLineItem($ioId, $lineItemId, $costId);

// Media Plan Line Items
$client->mediaPlanLineItems()->forMediaPlan($mediaPlanId);
$client->mediaPlanLineItems()->findForMediaPlan($mediaPlanId, $lineItemId);

// PMP Items
$client->pmpItems()->forPmp($pmpId);
$client->pmpItems()->findForPmp($pmpId, $itemId);

// PMP Item Daily Actuals
$client->pmpItemDailyActuals()->forPmpItem($pmpId, $itemId);
$client->pmpItemDailyActuals()->findForPmpItem($pmpId, $itemId, $actualId);
```

## Error Handling

The client throws specific exceptions for different error conditions:

```php
use FoundryCo\Boostr\Exceptions\AuthenticationException;
use FoundryCo\Boostr\Exceptions\ApiException;
use FoundryCo\Boostr\Exceptions\BoostrException;

try {
    $client->authenticate('user@example.com', 'wrong-password');
} catch (AuthenticationException $e) {
    // Invalid credentials, expired token, etc.
}

try {
    $account = $client->accounts()->find(99999);
} catch (ApiException $e) {
    $statusCode = $e->getCode();       // HTTP status code
    $response = $e->getResponse();     // PSR-7 Response object
    $body = $e->getErrorBody();        // Parsed JSON error body
}
```

## Custom Base URL

By default, the client connects to `https://app.boostr.com/api/`. You can specify a different base URL:

```php
$client = new BoostrClient('https://custom.boostr.com/api/');
```

## License

MIT
