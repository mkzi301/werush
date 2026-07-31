<?php

declare(strict_types=1);

namespace App\Providers;

use App\Domains\Shop\Repositories\BrandRepository;
use App\Domains\Shop\Repositories\CategoryRepository;
use App\Domains\Shop\Repositories\Contracts\BrandRepositoryInterface;
use App\Domains\Shop\Repositories\Contracts\CategoryRepositoryInterface;
use App\Domains\Shop\Repositories\Contracts\ProductRepositoryInterface;
use App\Domains\Shop\Repositories\ProductRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * All repository interface → implementation bindings.
     */
    public array $bindings = [
        ProductRepositoryInterface::class  => ProductRepository::class,
        CategoryRepositoryInterface::class => CategoryRepository::class,
        BrandRepositoryInterface::class    => BrandRepository::class,
        \App\Domains\User\Repositories\Contracts\UserRepositoryInterface::class => \App\Domains\User\Repositories\UserRepository::class,
        \App\Domains\Shop\Repositories\Contracts\CartRepositoryInterface::class => \App\Domains\Shop\Repositories\CartRepository::class,
        \App\Domains\Orders\Repositories\Contracts\OrderRepositoryInterface::class => \App\Domains\Orders\Repositories\OrderRepository::class,
        \App\Domains\Inventory\Repositories\Contracts\InventoryRepositoryInterface::class => \App\Domains\Inventory\Repositories\InventoryRepository::class,
        \App\Domains\Reviews\Repositories\Contracts\ReviewRepositoryInterface::class => \App\Domains\Reviews\Repositories\ReviewRepository::class,
    ];

    public function register(): void
    {
        foreach ($this->bindings as $interface => $implementation) {
            $this->app->bind($interface, $implementation);
        }
    }

    public function boot(): void
    {
        //
    }
}
