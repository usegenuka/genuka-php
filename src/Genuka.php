<?php

declare(strict_types=1);

namespace Genuka;

use Genuka\Exceptions\GenukaException;
use Genuka\Http\Client;
use Genuka\Services\AddressService;
use Genuka\Services\ArticleService;
use Genuka\Services\BlogService;
use Genuka\Services\CartService;
use Genuka\Services\CollectionService;
use Genuka\Services\CompanyService;
use Genuka\Services\CustomerService;
use Genuka\Services\OrderService;
use Genuka\Services\PageService;
use Genuka\Services\PaymentMethodService;
use Genuka\Services\ProductService;
use Genuka\Services\ShippingService;
use Genuka\Services\ShopService;

class Genuka
{
    private Client $http;
    private ?string $companyId = null;
    private ?string $shopId = null;

    // Services
    private CompanyService $companyService;
    private ShopService $shopService;
    private ProductService $productService;
    private CustomerService $customerService;
    private OrderService $orderService;
    private CollectionService $collectionService;
    private PageService $pageService;
    private BlogService $blogService;
    private ArticleService $articleService;
    private CartService $cartService;
    private AddressService $addressService;
    private PaymentMethodService $paymentMethodService;
    private ShippingService $shippingService;

    public function __construct(Client $http)
    {
        $this->http = $http;
        $this->initializeServices();
    }

    private function initializeServices(): void
    {
        $this->companyService = new CompanyService($this->http);
        $this->shopService = new ShopService($this->http);
        $this->productService = new ProductService($this->http);
        $this->customerService = new CustomerService($this->http);
        $this->orderService = new OrderService($this->http);
        $this->collectionService = new CollectionService($this->http);
        $this->pageService = new PageService($this->http);
        $this->blogService = new BlogService($this->http);
        $this->articleService = new ArticleService($this->http);
        $this->cartService = new CartService($this->http);
        $this->addressService = new AddressService($this->http);
        $this->paymentMethodService = new PaymentMethodService($this->http);
        $this->shippingService = new ShippingService($this->http);
    }

    /**
     * @param array $config
     * Create a new Genuka instance
     */
    public static function create(array $config = []): self
    {
        $configObj = Config::fromArray($config);
        $http = new Client($configObj);

        return new self($http);
    }

    /**
     * Initialize Genuka with domain resolution
     *
     * @param array $config
     * @throws GenukaException
     */
    public static function initialize(array $config = []): self
    {
        $sdk = self::create($config);

        if (isset($config["token"])) {
            $sdk->setToken($config["token"]);
        }

        if (isset($config["domain"])) {
            $sdk->setup($config["domain"]);
        }

        if (isset($config["id"]) || isset($config["companyId"])) {
            $sdk->setCompanyId($config["id"] ?? $config["companyId"]);
        }

        if (isset($config["shopId"])) {
            $sdk->setShopId($config["shopId"]);
        }

        return $sdk;
    }

    /**
     * Setup SDK with domain (resolves company and shop IDs)
     *
     * @throws GenukaException
     */
    public function setup(string $domain, bool $resolveShop = true): void
    {
        $this->companyId = $this->getCompanyIdByDomain($domain);
        $this->setCompanyId($this->companyId);

        if ($resolveShop) {
            $shopId = $this->getShopIdByDomain($domain);
            if ($shopId) {
                $this->setShopId($shopId);
            }
        }
    }

    /**
     * Get company ID from domain
     *
     * @throws GenukaException
     */
    public function getCompanyIdByDomain(string $domain): string
    {
        $response = $this->http->get("/company/from-domain", [
            "domain" => $domain,
        ]);

        if (!isset($response["id"])) {
            throw new GenukaException("Company ID not found in response");
        }

        return (string) $response["id"];
    }

    /**
     * Get shop ID from domain
     */
    public function getShopIdByDomain(string $domain): ?string
    {
        try {
            $shops = $this->http->get("/shops");

            if (empty($shops)) {
                return null;
            }

            $normalizedDomain = strtolower($domain);

            foreach ($shops as $shop) {
                if (!isset($shop["domains"]) || !is_array($shop["domains"])) {
                    continue;
                }

                foreach ($shop["domains"] as $d) {
                    if (
                        isset($d["domain"]) &&
                        strtolower($d["domain"]) === $normalizedDomain
                    ) {
                        return (string) $shop["id"];
                    }
                }
            }

            // Fallback to first shop
            return isset($shops[0]["id"]) ? (string) $shops[0]["id"] : null;
        } catch (\Exception) {
            return null;
        }
    }

    public function setToken(string $token): void
    {
        $this->http->setToken($token);
    }

    public function setCompanyId(string $companyId): void
    {
        $this->companyId = $companyId;
        $this->http->setCompanyId($companyId);
    }

    public function setShopId(string $shopId): void
    {
        $this->shopId = $shopId;
        $this->http->setShopId($shopId);
    }

    public function setLang(string $lang): void
    {
        $this->http->setLang($lang);
    }

    // Service getters
    public function company(): CompanyService
    {
        return $this->companyService;
    }

    public function shops(): ShopService
    {
        return $this->shopService;
    }

    public function products(): ProductService
    {
        return $this->productService;
    }

    public function customers(): CustomerService
    {
        return $this->customerService;
    }

    public function orders(): OrderService
    {
        return $this->orderService;
    }

    public function collections(): CollectionService
    {
        return $this->collectionService;
    }

    public function pages(): PageService
    {
        return $this->pageService;
    }

    public function blogs(): BlogService
    {
        return $this->blogService;
    }

    public function articles(): ArticleService
    {
        return $this->articleService;
    }

    public function cart(): CartService
    {
        return $this->cartService;
    }

    public function addresses(): AddressService
    {
        return $this->addressService;
    }

    public function paymentMethods(): PaymentMethodService
    {
        return $this->paymentMethodService;
    }

    public function shippings(): ShippingService
    {
        return $this->shippingService;
    }

    public function getCompanyId(): ?string
    {
        return $this->companyId;
    }

    public function getShopId(): ?string
    {
        return $this->shopId;
    }
}
