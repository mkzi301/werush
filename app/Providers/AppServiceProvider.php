<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->register(RepositoryServiceProvider::class);

        // Dynamic Payment Gateway Binding
        $this->app->singleton(\App\Domains\Payments\Gateways\PaymentGatewayInterface::class, function ($app) {
            $driver = config('payment.default', 'mock');
            $gatewayClass = config("payment.gateways.{$driver}.class");
            return $app->make($gatewayClass);
        });

        // Dynamic Webhook Verifier Binding
        $this->app->singleton(\App\Domains\Payments\Verifiers\WebhookVerifierInterface::class, function ($app) {
            $driver = config('payment.default', 'mock');
            $verifierClass = config("payment.gateways.{$driver}.verifier");
            return $app->make($verifierClass);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(\App\Domains\User\Models\Address::class, \App\Policies\AddressPolicy::class);
        Gate::policy(\App\Domains\Shop\Models\CartItem::class, \App\Policies\CartPolicy::class);
        Gate::policy(\App\Domains\User\Models\Wishlist::class, \App\Policies\WishlistPolicy::class);
        Gate::policy(\App\Domains\Orders\Models\Order::class, \App\Policies\OrderPolicy::class);
        Gate::policy(\App\Domains\Shop\Models\Product::class, \App\Policies\ProductPolicy::class);
        Gate::policy(\App\Domains\Inventory\Models\InventoryReservation::class, \App\Policies\InventoryPolicy::class);
        Gate::policy(\App\Domains\Reviews\Models\Review::class, \App\Policies\ReviewPolicy::class);

        // Customize Verification Email Template
        \Illuminate\Auth\Notifications\VerifyEmail::toMailUsing(function ($notifiable, string $url) {
            return (new \Illuminate\Notifications\Messages\MailMessage)
                ->subject('Verify Your WeRush Account')
                ->view('emails.verify-email', [
                    'url'  => $url,
                    'name' => $notifiable->name,
                ]);
        });

        // Customize Password Reset Email Template
        \Illuminate\Auth\Notifications\ResetPassword::toMailUsing(function ($notifiable, string $token) {
            $url = url(route('password.reset', [
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ], false));

            return (new \Illuminate\Notifications\Messages\MailMessage)
                ->subject('Reset Your WeRush Password')
                ->view('emails.reset-password', [
                    'url'  => $url,
                    'name' => $notifiable->name,
                ]);
        });
    }
}
