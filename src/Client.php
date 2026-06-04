<?php

declare(strict_types=1);

namespace Defontana\Sdk;

use Defontana\Sdk\Auth\AuthManager;
use Defontana\Sdk\Http\HttpClient;
use Defontana\Sdk\Service\AccountingService;
use Defontana\Sdk\Service\AuthService;
use Defontana\Sdk\Service\CompanyService;
use Defontana\Sdk\Service\DispatchService;
use Defontana\Sdk\Service\EnvironmentService;
use Defontana\Sdk\Service\InventoryService;
use Defontana\Sdk\Service\OrderService;
use Defontana\Sdk\Service\PaymentService;
use Defontana\Sdk\Service\PaySheetService;
use Defontana\Sdk\Service\PricingService;
use Defontana\Sdk\Service\PurchaseOrderService;
use Defontana\Sdk\Service\PurchaseService;
use Defontana\Sdk\Service\SaleService;
use Defontana\Sdk\Service\SubscriptionService;
use Defontana\Sdk\Service\UserService;

/**
 * Punto de entrada del SDK Defontana.
 *
 * Uso típico:
 *
 *   $config = new \Defontana\Sdk\Config(client: 'XXX', company: 'YYY', user: 'ZZZ', password: '***');
 *   $defontana = new \Defontana\Sdk\Client($config);
 *
 *   // El login se realiza de forma transparente la primera vez que se hace una llamada.
 *   $clientes = $defontana->sale()->getClients(status: 1, itemsPerPage: 50, pageNumber: 1);
 *
 *   // O explícito:
 *   $defontana->auth()->login();
 */
final class Client
{
    private readonly HttpClient $http;
    private readonly AuthManager $authManager;

    private ?AuthService $auth = null;
    private ?AccountingService $accounting = null;
    private ?CompanyService $company = null;
    private ?DispatchService $dispatch = null;
    private ?EnvironmentService $environment = null;
    private ?InventoryService $inventory = null;
    private ?OrderService $order = null;
    private ?PaymentService $payment = null;
    private ?PaySheetService $paySheet = null;
    private ?PricingService $pricing = null;
    private ?PurchaseService $purchase = null;
    private ?PurchaseOrderService $purchaseOrder = null;
    private ?SaleService $sale = null;
    private ?SubscriptionService $subscription = null;
    private ?UserService $user = null;

    public function __construct(public readonly Config $config)
    {
        $this->http = new HttpClient($config);
        $this->authManager = new AuthManager($config, $this->http);
    }

    public function auth(): AuthService
    {
        return $this->auth ??= new AuthService($this->http, $this->authManager);
    }

    public function accounting(): AccountingService
    {
        return $this->accounting ??= new AccountingService($this->http, $this->authManager);
    }

    public function company(): CompanyService
    {
        return $this->company ??= new CompanyService($this->http, $this->authManager);
    }

    public function dispatch(): DispatchService
    {
        return $this->dispatch ??= new DispatchService($this->http, $this->authManager);
    }

    public function environment(): EnvironmentService
    {
        return $this->environment ??= new EnvironmentService($this->http, $this->authManager);
    }

    public function inventory(): InventoryService
    {
        return $this->inventory ??= new InventoryService($this->http, $this->authManager);
    }

    public function order(): OrderService
    {
        return $this->order ??= new OrderService($this->http, $this->authManager);
    }

    public function payment(): PaymentService
    {
        return $this->payment ??= new PaymentService($this->http, $this->authManager);
    }

    public function paySheet(): PaySheetService
    {
        return $this->paySheet ??= new PaySheetService($this->http, $this->authManager);
    }

    public function pricing(): PricingService
    {
        return $this->pricing ??= new PricingService($this->http, $this->authManager);
    }

    public function purchase(): PurchaseService
    {
        return $this->purchase ??= new PurchaseService($this->http, $this->authManager);
    }

    public function purchaseOrder(): PurchaseOrderService
    {
        return $this->purchaseOrder ??= new PurchaseOrderService($this->http, $this->authManager);
    }

    public function sale(): SaleService
    {
        return $this->sale ??= new SaleService($this->http, $this->authManager);
    }

    public function subscription(): SubscriptionService
    {
        return $this->subscription ??= new SubscriptionService($this->http, $this->authManager);
    }

    public function user(): UserService
    {
        return $this->user ??= new UserService($this->http, $this->authManager);
    }
}
