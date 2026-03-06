<?php

namespace Yebto\InvoicingAPI;

use Illuminate\Support\ServiceProvider;

class InvoicingAPIServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/yebto-invoicing.php', 'yebto-invoicing');

        $this->app->singleton('yebto-invoicing', function () {
            return new InvoicingAPI(config('yebto-invoicing'));
        });
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../config/yebto-invoicing.php' => config_path('yebto-invoicing.php'),
        ], 'yebto-invoicing-config');
    }
}
