<?php

namespace Calq\WhatsApp;

use Calq\WhatsApp\Webhook\WebhookHandler;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class WhatsAppServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/whatsapp.php',
            'whatsapp'
        );

        $this->app->singleton('whatsapp', function ($app) {
            /** @var array<string, mixed> $config */
            $config = config('whatsapp', []);

            return new WhatsAppClient($config);
        });

        $this->app->singleton(WebhookHandler::class, function ($app) {
            return new WebhookHandler;
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->registerRoutes();

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/whatsapp.php' => config_path('whatsapp.php'),
            ], 'whatsapp-config');
        }
    }

    /**
     * Register the package routes.
     */
    protected function registerRoutes(): void
    {
        /** @var array<int, string>|string $middleware */
        $middleware = config('whatsapp.webhook_middleware', ['api']);

        Route::group([
            'middleware' => $middleware,
        ], function () {
            $this->loadRoutesFrom(__DIR__ . '/../routes/webhook.php');
        });
    }
}
