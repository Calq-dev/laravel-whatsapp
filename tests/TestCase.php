<?php

namespace Calq\WhatsApp\Tests;

use Calq\WhatsApp\WhatsAppServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();
    }

    protected function getPackageProviders($app)
    {
        return [
            WhatsAppServiceProvider::class,
        ];
    }

    protected function getEnvironmentSetUp($app)
    {
        // Setup default configuration
        $app['config']->set('whatsapp.api_url', 'https://graph.facebook.com/v24.0');
        $app['config']->set('whatsapp.access_token', 'test_access_token');
        $app['config']->set('whatsapp.phone_number_id', '123456789');
        $app['config']->set('whatsapp.webhook_verify_token', 'test_verify_token');
        $app['config']->set('whatsapp.app_secret', 'test_app_secret');
        $app['config']->set('whatsapp.log_webhooks', false);
    }
}
