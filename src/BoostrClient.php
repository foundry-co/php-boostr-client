<?php

declare(strict_types=1);

namespace FoundryCo\Boostr;

use FoundryCo\Boostr\Exceptions\ApiException;
use FoundryCo\Boostr\Exceptions\AuthenticationException;
use FoundryCo\Boostr\Requests\AuthenticateRequest;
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
use Saloon\Http\Faking\MockClient;

class BoostrClient
{
    protected BoostrConnector $connector;

    public function __construct(
        ?string $baseUrl = null,
        ?BoostrConnector $connector = null,
    ) {
        $this->connector = $connector ?? new BoostrConnector($baseUrl ?? 'https://app.boostr.com');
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
            $response = $this->connector->send(new AuthenticateRequest($email, $password));
            $data = $response->json();
        } catch (AuthenticationException) {
            throw AuthenticationException::invalidCredentials();
        }

        if (empty($data['jwt'])) {
            throw AuthenticationException::invalidCredentials();
        }

        $this->connector->withTokenAuth($data['jwt']);

        return $this;
    }

    /**
     * Set an existing token for authentication.
     */
    public function setToken(string $token): self
    {
        $this->connector->withTokenAuth($token);

        return $this;
    }

    /**
     * Get the current authentication token.
     */
    public function getToken(): ?string
    {
        $auth = $this->connector->getAuthenticator();

        if ($auth instanceof \Saloon\Http\Auth\TokenAuthenticator) {
            return $auth->token;
        }

        return null;
    }

    /**
     * Check if the client is authenticated.
     */
    public function isAuthenticated(): bool
    {
        return $this->connector->getAuthenticator() !== null;
    }

    /**
     * Expose the connector for testing or advanced usage.
     */
    public function getConnector(): BoostrConnector
    {
        return $this->connector;
    }

    /**
     * Attach a Saloon MockClient for testing.
     */
    public function withMockClient(MockClient $mockClient): self
    {
        $this->connector->withMockClient($mockClient);

        return $this;
    }

    // Resource accessors

    public function activities(): Activities
    {
        return new Activities($this->connector);
    }

    public function activityTypes(): ActivityTypes
    {
        return new ActivityTypes($this->connector);
    }

    public function accounts(): Accounts
    {
        return new Accounts($this->connector);
    }

    public function contacts(): Contacts
    {
        return new Contacts($this->connector);
    }

    public function contracts(): Contracts
    {
        return new Contracts($this->connector);
    }

    public function dealProducts(): DealProducts
    {
        return new DealProducts($this->connector);
    }

    public function deals(): Deals
    {
        return new Deals($this->connector);
    }

    public function displayLineItems(): DisplayLineItems
    {
        return new DisplayLineItems($this->connector);
    }

    public function ios(): Ios
    {
        return new Ios($this->connector);
    }

    public function ioLineItems(): IoLineItems
    {
        return new IoLineItems($this->connector);
    }

    public function itemizedCosts(): ItemizedCosts
    {
        return new ItemizedCosts($this->connector);
    }

    public function leads(): Leads
    {
        return new Leads($this->connector);
    }

    public function mediaPlans(): MediaPlans
    {
        return new MediaPlans($this->connector);
    }

    public function mediaPlanLineItems(): MediaPlanLineItems
    {
        return new MediaPlanLineItems($this->connector);
    }

    public function pmps(): Pmps
    {
        return new Pmps($this->connector);
    }

    public function pmpItems(): PmpItems
    {
        return new PmpItems($this->connector);
    }

    public function pmpItemDailyActuals(): PmpItemDailyActuals
    {
        return new PmpItemDailyActuals($this->connector);
    }

    public function products(): Products
    {
        return new Products($this->connector);
    }

    public function quotas(): Quotas
    {
        return new Quotas($this->connector);
    }

    public function rateCards(): RateCards
    {
        return new RateCards($this->connector);
    }

    public function agreements(): Agreements
    {
        return new Agreements($this->connector);
    }

    public function agreementStatuses(): AgreementStatuses
    {
        return new AgreementStatuses($this->connector);
    }

    public function agreementTypes(): AgreementTypes
    {
        return new AgreementTypes($this->connector);
    }

    public function stages(): Stages
    {
        return new Stages($this->connector);
    }

    public function teams(): Teams
    {
        return new Teams($this->connector);
    }

    public function trafficLineItems(): TrafficLineItems
    {
        return new TrafficLineItems($this->connector);
    }

    public function users(): Users
    {
        return new Users($this->connector);
    }

    public function billingCredits(): BillingCredits
    {
        return new BillingCredits($this->connector);
    }

    public function contentFees(): ContentFees
    {
        return new ContentFees($this->connector);
    }

    public function dealAccess(): DealAccess
    {
        return new DealAccess($this->connector);
    }

    public function integrations(): Integrations
    {
        return new Integrations($this->connector);
    }

    public function inventoryAttributeCategories(): InventoryAttributeCategories
    {
        return new InventoryAttributeCategories($this->connector);
    }

    public function inventoryAttributes(): InventoryAttributes
    {
        return new InventoryAttributes($this->connector);
    }

    public function inventoryItems(): InventoryItems
    {
        return new InventoryItems($this->connector);
    }

    public function inventoryItemPeriods(): InventoryItemPeriods
    {
        return new InventoryItemPeriods($this->connector);
    }

    public function ioInvoices(): IoInvoices
    {
        return new IoInvoices($this->connector);
    }

    public function mergeAccounts(): MergeAccounts
    {
        return new MergeAccounts($this->connector);
    }

    public function reportItems(): ReportItems
    {
        return new ReportItems($this->connector);
    }

    public function transactions(): Transactions
    {
        return new Transactions($this->connector);
    }
}
