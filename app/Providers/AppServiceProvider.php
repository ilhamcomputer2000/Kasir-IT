<?php

namespace App\Providers;

use App\Models\Customer;
use App\Models\Sale;
use App\Models\ServiceItem;
use App\Policies\CustomerPolicy;
use App\Policies\SalePolicy;
use App\Policies\ServiceItemPolicy;
use App\Support\AuditLogger;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Customer::class, CustomerPolicy::class);
        Gate::policy(ServiceItem::class, ServiceItemPolicy::class);
        Gate::policy(Sale::class, SalePolicy::class);

        Event::listen(Login::class, function (Login $event): void {
            auth()->setUser($event->user);
            AuditLogger::log('auth.login', 'User', $event->user->id, [
                'email' => $event->user->email,
            ]);
        });

        Event::listen(Logout::class, function (Logout $event): void {
            if ($event->user) {
                AuditLogger::log('auth.logout', 'User', $event->user->id, [
                    'email' => $event->user->email,
                ]);
            }
        });
    }
}
