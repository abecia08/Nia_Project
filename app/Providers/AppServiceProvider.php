<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;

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
        View::composer('components.header', function (ViewInstance $view): void {
            $user = auth()->user();

            $view->with([
                'headerNotifications' => $user?->notifications()->latest()->limit(5)->get() ?? collect(),
                'unreadNotificationCount' => $user?->unreadNotifications()->count() ?? 0,
            ]);
        });
    }
}
