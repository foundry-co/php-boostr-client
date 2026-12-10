<?php

declare(strict_types=1);

namespace FoundryCo\Boostr;

use FoundryCo\Boostr\Exceptions\ApiException;
use FoundryCo\Boostr\Exceptions\AuthenticationException;
use FoundryCo\Boostr\Resources\Accounts;
use FoundryCo\Boostr\Resources\Activities;
use FoundryCo\Boostr\Resources\ActivityTypes;
use FoundryCo\Boostr\Resources\Agreements;
use FoundryCo\Boostr\Resources\AgreementStatuses;
use FoundryCo\Boostr\Resources\AgreementTypes;
use FoundryCo\Boostr\Resources\BillingCredits;
use FoundryCo\Boostr\Resources\Contacts;
use FoundryCo\Boostr\Resources\ContentFees;
use FoundryCo\Boostr\Resources\Contracts;
use FoundryCo\Boostr\Resources\DealAccess;
use FoundryCo\Boostr\Resources\DealProducts;
use FoundryCo\Boostr\Resources\Deals;
use FoundryCo\Boostr\Resources\DisplayLineItems;
use FoundryCo\Boostr\Resources\Integrations;
use FoundryCo\Boostr\Resources\InventoryAttributeCategories;
use FoundryCo\Boostr\Resources\InventoryAttributes;
use FoundryCo\Boostr\Resources\InventoryItemPeriods;
use FoundryCo\Boostr\Resources\InventoryItems;
use FoundryCo\Boostr\Resources\IoInvoices;
use FoundryCo\Boostr\Resources\IoLineItems;
use FoundryCo\Boostr\Resources\Ios;
use FoundryCo\Boostr\Resources\ItemizedCosts;
use FoundryCo\Boostr\Resources\Leads;
use FoundryCo\Boostr\Resources\MediaPlanLineItems;
use FoundryCo\Boostr\Resources\MediaPlans;
use FoundryCo\Boostr\Resources\MergeAccounts;
use FoundryCo\Boostr\Resources\PmpItemDailyActuals;
use FoundryCo\Boostr\Resources\PmpItems;
use FoundryCo\Boostr\Resources\Pmps;
use FoundryCo\Boostr\Resources\Products;
use FoundryCo\Boostr\Resources\Quotas;
use FoundryCo\Boostr\Resources\RateCards;
use FoundryCo\Boostr\Resources\ReportItems;
use FoundryCo\Boostr\Resources\Stages;
use FoundryCo\Boostr\Resources\Teams;
use FoundryCo\Boostr\Resources\TrafficLineItems;
use FoundryCo\Boostr\Resources\Transactions;
use FoundryCo\Boostr\Resources\Users;
use GuzzleHttp\Client as HttpClient;
use GuzzleHttp\Exception\GuzzleException;
use Psr\Http\Message\ResponseInterface;

class BoostrClient
{
    protected HttpClient $httpClient;
    protected ?string $token = null;
    protected string $baseUrl;

    protected const DEFAULT_BASE_URL = 'https://app.boostr.com';
    public const ACCEPT_PUBLIC = 'application/vnd.boostr.public, application/json';
    public const ACCEPT_DATAEXPORT = 'application/vnd.boostr.dataexport, application/json';
    public const ACCEPT_JSON = 'application/json';

    public function __construct(
        ?string $baseUrl = null,
        ?HttpClient $httpClient = null,
    ) {
        $this->baseUrl = rtrim($baseUrl ?? self::DEFAULT_BASE_URL, '/');
        $this->httpClient = $httpClient ?? new HttpClient([
            'base_uri' => $this->baseUrl,
            'timeout' => 30,
        ]);
    }

    /**
     * Authenticate with email and password to obtain a token.
     *
     * @throws AuthenticationException
     * @throws ApiException
     */
    public function authenticate(string $email, string $password): self
    {
        try {
            $response = $this->httpClient->post('/api/user_token', [
                'headers' => $this->getBaseHeaders(),
                'json' => [
                    'auth' => [
                        'email' => $email,
                        'password' => $password,
                    ],
                ],
            ]);

            $data = $this->decodeResponse($response);

            if (!isset($data['jwt'])) {
                throw AuthenticationException::invalidCredentials();
            }

            $this->token = $data['jwt'];

            return $this;
        } catch (GuzzleException $e) {
            if ($e->getCode() === 401) {
                throw AuthenticationException::invalidCredentials();
            }

            throw new ApiException($e->getMessage(), $e->getCode(), $e);
        }
    }

    /**
     * Set an existing token for authentication.
     */
    public function setToken(string $token): self
    {
        $this->token = $token;

        return $this;
    }

    /**
     * Get the current authentication token.
     */
    public function getToken(): ?string
    {
        return $this->token;
    }

    /**
     * Check if the client is authenticated.
     */
    public function isAuthenticated(): bool
    {
        return $this->token !== null;
    }

    /**
     * Make a GET request to the API.
     *
     * @throws AuthenticationException
     * @throws ApiException
     */
    public function get(string $endpoint, array $query = [], ?string $accept = null): array
    {
        $options = ['query' => $query];
        if ($accept !== null) {
            $options['headers'] = ['Accept' => $accept];
        }

        return $this->request('GET', $endpoint, $options);
    }

    /**
     * Make a POST request to the API.
     *
     * @throws AuthenticationException
     * @throws ApiException
     */
    public function post(string $endpoint, array $data = [], ?string $accept = null): array
    {
        return $this->request('POST', $endpoint, $this->withAccept(['json' => $data], $accept));
    }

    /**
     * Make a PUT request to the API.
     *
     * @throws AuthenticationException
     * @throws ApiException
     */
    public function put(string $endpoint, array $data = [], ?string $accept = null): array
    {
        return $this->request('PUT', $endpoint, $this->withAccept(['json' => $data], $accept));
    }

    /**
     * Make a PATCH request to the API.
     *
     * @throws AuthenticationException
     * @throws ApiException
     */
    public function patch(string $endpoint, array $data = [], ?string $accept = null): array
    {
        return $this->request('PATCH', $endpoint, $this->withAccept(['json' => $data], $accept));
    }

    /**
     * Make a DELETE request to the API.
     *
     * @throws AuthenticationException
     * @throws ApiException
     */
    public function delete(string $endpoint, ?string $accept = null): array
    {
        return $this->request('DELETE', $endpoint, $this->withAccept([], $accept));
    }

    /**
     * Add a per-request Accept header override to request options.
     */
    protected function withAccept(array $options, ?string $accept): array
    {
        if ($accept !== null) {
            $options['headers'] = ['Accept' => $accept];
        }

        return $options;
    }

    /**
     * Make an API request.
     *
     * @throws AuthenticationException
     * @throws ApiException
     */
    public function request(string $method, string $endpoint, array $options = []): array
    {
        if (!$this->isAuthenticated()) {
            throw AuthenticationException::missingToken();
        }

        $options['headers'] = array_merge(
            $this->getBaseHeaders(),
            $this->getAuthHeaders(),
            $options['headers'] ?? []
        );

        try {
            $response = $this->httpClient->request($method, '/api' . $endpoint, $options);

            return $this->decodeResponse($response);
        } catch (GuzzleException $e) {
            $this->handleGuzzleException($e);
        }
    }

    /**
     * Get the base headers for all requests.
     */
    protected function getBaseHeaders(): array
    {
        return [
            'Content-Type' => 'application/json;charset=UTF-8',
            'Accept' => 'application/vnd.boostr.public, application/json',
            'Accept-Encoding' => 'gzip, deflate',
        ];
    }

    /**
     * Get the authentication headers.
     */
    protected function getAuthHeaders(): array
    {
        return [
            'Authorization' => 'Bearer ' . $this->token,
        ];
    }

    /**
     * Decode a JSON response.
     *
     * Non-array JSON bodies (e.g. the string "ok") are normalised to ['result' => <value>]
     * so callers always receive an array.
     */
    protected function decodeResponse(ResponseInterface $response): array
    {
        $body = (string) $response->getBody();

        if (empty($body)) {
            return [];
        }

        $decoded = json_decode($body, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new ApiException('Failed to decode JSON response: ' . json_last_error_msg());
        }

        return is_array($decoded) ? $decoded : ['result' => $decoded];
    }

    /**
     * Handle Guzzle exceptions.
     *
     * @throws ApiException
     * @throws AuthenticationException
     */
    protected function handleGuzzleException(GuzzleException $e): never
    {
        if (method_exists($e, 'getResponse') && $e->getResponse() !== null) {
            $response = $e->getResponse();
            $statusCode = $response->getStatusCode();

            if ($statusCode === 401) {
                throw AuthenticationException::tokenExpired();
            }

            if ($statusCode === 429) {
                throw ApiException::rateLimited();
            }

            throw ApiException::fromResponse($response);
        }

        throw new ApiException($e->getMessage(), (int) $e->getCode(), $e);
    }

    // Resource accessors

    public function activities(): Activities
    {
        return new Activities($this);
    }

    public function activityTypes(): ActivityTypes
    {
        return new ActivityTypes($this);
    }

    public function accounts(): Accounts
    {
        return new Accounts($this);
    }

    public function contacts(): Contacts
    {
        return new Contacts($this);
    }

    public function contracts(): Contracts
    {
        return new Contracts($this);
    }

    public function dealProducts(): DealProducts
    {
        return new DealProducts($this);
    }

    public function deals(): Deals
    {
        return new Deals($this);
    }

    public function displayLineItems(): DisplayLineItems
    {
        return new DisplayLineItems($this);
    }

    public function ios(): Ios
    {
        return new Ios($this);
    }

    public function ioLineItems(): IoLineItems
    {
        return new IoLineItems($this);
    }

    public function itemizedCosts(): ItemizedCosts
    {
        return new ItemizedCosts($this);
    }

    public function leads(): Leads
    {
        return new Leads($this);
    }

    public function mediaPlans(): MediaPlans
    {
        return new MediaPlans($this);
    }

    public function mediaPlanLineItems(): MediaPlanLineItems
    {
        return new MediaPlanLineItems($this);
    }

    public function pmps(): Pmps
    {
        return new Pmps($this);
    }

    public function pmpItems(): PmpItems
    {
        return new PmpItems($this);
    }

    public function pmpItemDailyActuals(): PmpItemDailyActuals
    {
        return new PmpItemDailyActuals($this);
    }

    public function products(): Products
    {
        return new Products($this);
    }

    public function quotas(): Quotas
    {
        return new Quotas($this);
    }

    public function rateCards(): RateCards
    {
        return new RateCards($this);
    }

    public function agreements(): Agreements
    {
        return new Agreements($this);
    }

    public function agreementStatuses(): AgreementStatuses
    {
        return new AgreementStatuses($this);
    }

    public function agreementTypes(): AgreementTypes
    {
        return new AgreementTypes($this);
    }

    public function stages(): Stages
    {
        return new Stages($this);
    }

    public function teams(): Teams
    {
        return new Teams($this);
    }

    public function trafficLineItems(): TrafficLineItems
    {
        return new TrafficLineItems($this);
    }

    public function users(): Users
    {
        return new Users($this);
    }

    public function billingCredits(): BillingCredits
    {
        return new BillingCredits($this);
    }

    public function contentFees(): ContentFees
    {
        return new ContentFees($this);
    }

    public function dealAccess(): DealAccess
    {
        return new DealAccess($this);
    }

    public function integrations(): Integrations
    {
        return new Integrations($this);
    }

    public function inventoryAttributeCategories(): InventoryAttributeCategories
    {
        return new InventoryAttributeCategories($this);
    }

    public function inventoryAttributes(): InventoryAttributes
    {
        return new InventoryAttributes($this);
    }

    public function inventoryItems(): InventoryItems
    {
        return new InventoryItems($this);
    }

    public function inventoryItemPeriods(): InventoryItemPeriods
    {
        return new InventoryItemPeriods($this);
    }

    public function ioInvoices(): IoInvoices
    {
        return new IoInvoices($this);
    }

    public function mergeAccounts(): MergeAccounts
    {
        return new MergeAccounts($this);
    }

    public function reportItems(): ReportItems
    {
        return new ReportItems($this);
    }

    public function transactions(): Transactions
    {
        return new Transactions($this);
    }
}
