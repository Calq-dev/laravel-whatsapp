<?php

namespace Calq\WhatsApp\Tests\Unit;

use Calq\WhatsApp\Resources\Media;
use Calq\WhatsApp\Resources\Messages;
use Calq\WhatsApp\Tests\TestCase;
use Calq\WhatsApp\WhatsAppClient;

class WhatsAppClientTest extends TestCase
{
    public function test_it_can_be_instantiated_with_config()
    {
        $client = new WhatsAppClient([
            'api_url' => 'https://graph.facebook.com/v24.0',
            'access_token' => 'test_token',
            'phone_number_id' => '123456789',
        ]);

        $this->assertInstanceOf(WhatsAppClient::class, $client);
        $this->assertEquals('https://graph.facebook.com/v24.0', $client->getApiUrl());
        $this->assertEquals('test_token', $client->getAccessToken());
        $this->assertEquals('123456789', $client->getPhoneNumberId());
    }

    public function test_it_uses_default_values_when_no_config_provided()
    {
        $client = new WhatsAppClient;

        $this->assertEquals('https://graph.facebook.com/v24.0', $client->getApiUrl());
        $this->assertEquals('', $client->getAccessToken());
        $this->assertEquals('', $client->getPhoneNumberId());
    }

    public function test_it_can_be_created_with_make_method()
    {
        $client = WhatsAppClient::make('my_token', '987654321');

        $this->assertInstanceOf(WhatsAppClient::class, $client);
        $this->assertEquals('my_token', $client->getAccessToken());
        $this->assertEquals('987654321', $client->getPhoneNumberId());
        $this->assertEquals('https://graph.facebook.com/v24.0', $client->getApiUrl());
    }

    public function test_it_can_be_created_with_make_method_and_custom_api_url()
    {
        $client = WhatsAppClient::make('my_token', '987654321', 'https://custom-api.com');

        $this->assertEquals('my_token', $client->getAccessToken());
        $this->assertEquals('987654321', $client->getPhoneNumberId());
        $this->assertEquals('https://custom-api.com', $client->getApiUrl());
    }

    public function test_it_can_set_config_from_array()
    {
        $client = new WhatsAppClient;

        $result = $client->setConfig([
            'access_token' => 'array_token',
            'phone_number_id' => '111222333',
            'api_url' => 'https://array-api.com',
        ]);

        $this->assertSame($client, $result);
        $this->assertEquals('array_token', $client->getAccessToken());
        $this->assertEquals('111222333', $client->getPhoneNumberId());
        $this->assertEquals('https://array-api.com', $client->getApiUrl());
    }

    public function test_it_can_set_partial_config_from_array()
    {
        $client = new WhatsAppClient([
            'access_token' => 'original_token',
            'phone_number_id' => 'original_id',
            'api_url' => 'https://original-api.com',
        ]);

        $client->setConfig([
            'access_token' => 'updated_token',
        ]);

        $this->assertEquals('updated_token', $client->getAccessToken());
        $this->assertEquals('original_id', $client->getPhoneNumberId());
        $this->assertEquals('https://original-api.com', $client->getApiUrl());
    }

    public function test_it_ignores_unknown_keys_in_set_config()
    {
        $client = new WhatsAppClient;

        $result = $client->setConfig([
            'access_token' => 'valid_token',
            'unknown_key' => 'unknown_value',
            'another_key' => 'another_value',
        ]);

        $this->assertSame($client, $result);
        $this->assertEquals('valid_token', $client->getAccessToken());
    }

    public function test_it_can_set_access_token()
    {
        $client = new WhatsAppClient;

        $result = $client->setAccessToken('new_token');

        $this->assertSame($client, $result);
        $this->assertEquals('new_token', $client->getAccessToken());
    }

    public function test_it_can_set_phone_number_id()
    {
        $client = new WhatsAppClient;

        $result = $client->setPhoneNumberId('999888777');

        $this->assertSame($client, $result);
        $this->assertEquals('999888777', $client->getPhoneNumberId());
    }

    public function test_it_can_set_api_url()
    {
        $client = new WhatsAppClient;

        $result = $client->setApiUrl('https://custom-api.example.com');

        $this->assertSame($client, $result);
        $this->assertEquals('https://custom-api.example.com', $client->getApiUrl());
    }

    public function test_it_supports_method_chaining()
    {
        $client = new WhatsAppClient;

        $result = $client
            ->setAccessToken('chained_token')
            ->setPhoneNumberId('111222333')
            ->setApiUrl('https://chained-api.com');

        $this->assertSame($client, $result);
        $this->assertEquals('chained_token', $client->getAccessToken());
        $this->assertEquals('111222333', $client->getPhoneNumberId());
        $this->assertEquals('https://chained-api.com', $client->getApiUrl());
    }

    public function test_it_returns_messages_resource()
    {
        $client = new WhatsAppClient;

        $messages = $client->messages();

        $this->assertInstanceOf(Messages::class, $messages);
    }

    public function test_it_returns_media_resource()
    {
        $client = new WhatsAppClient;

        $media = $client->media();

        $this->assertInstanceOf(Media::class, $media);
    }

    public function test_it_can_be_resolved_from_container()
    {
        $client = $this->app->make('whatsapp');

        $this->assertInstanceOf(WhatsAppClient::class, $client);
        $this->assertEquals('test_access_token', $client->getAccessToken());
        $this->assertEquals('123456789', $client->getPhoneNumberId());
    }

    public function test_it_is_singleton_in_container()
    {
        $client1 = $this->app->make('whatsapp');
        $client2 = $this->app->make('whatsapp');

        $this->assertSame($client1, $client2);
    }
}
