<?php

namespace Calq\WhatsApp\Tests\Unit\Resources;

use Calq\WhatsApp\Messages\TextMessage;
use Calq\WhatsApp\Tests\TestCase;
use Calq\WhatsApp\WhatsAppClient;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;

class MessagesTest extends TestCase
{
    protected WhatsAppClient $client;

    protected function setUp(): void
    {
        parent::setUp();

        $this->client = new WhatsAppClient([
            'api_url' => 'https://graph.facebook.com/v24.0',
            'access_token' => 'test_token',
            'phone_number_id' => '123456789',
        ]);
    }

    public function test_it_can_send_text_message()
    {
        Http::fake([
            'https://graph.facebook.com/v24.0/123456789/messages' => Http::response([
                'messaging_product' => 'whatsapp',
                'contacts' => [['input' => '1234567890', 'wa_id' => '1234567890']],
                'messages' => [['id' => 'wamid.test123']],
            ], 200),
        ]);

        $response = $this->client->messages()->send('1234567890', 'Hello World');

        Http::assertSent(function ($request) {
            return $request->url() === 'https://graph.facebook.com/v24.0/123456789/messages'
                && $request['messaging_product'] === 'whatsapp'
                && $request['to'] === '1234567890'
                && $request['type'] === 'text'
                && $request['text']['body'] === 'Hello World';
        });

        $this->assertEquals('wamid.test123', $response['messages'][0]['id']);
    }

    public function test_it_can_send_message_object()
    {
        Http::fake([
            '*' => Http::response(['messages' => [['id' => 'wamid.test123']]], 200),
        ]);

        $message = new TextMessage('Hello World');
        $response = $this->client->messages()->send('1234567890', $message);

        Http::assertSent(function ($request) {
            return $request['text']['body'] === 'Hello World';
        });

        $this->assertEquals('wamid.test123', $response['messages'][0]['id']);
    }

    public function test_it_can_send_contextual_reply()
    {
        Http::fake([
            '*' => Http::response(['messages' => [['id' => 'wamid.test123']]], 200),
        ]);

        $this->client->messages()->send('1234567890', 'Reply message', 'msg_original_123');

        Http::assertSent(function ($request) {
            return isset($request['context'])
                && $request['context']['message_id'] === 'msg_original_123';
        });
    }

    public function test_it_can_use_reply_method()
    {
        Http::fake([
            '*' => Http::response(['messages' => [['id' => 'wamid.test123']]], 200),
        ]);

        $this->client->messages()->reply('1234567890', 'msg_original_123', 'Reply message');

        Http::assertSent(function ($request) {
            return $request['text']['body'] === 'Reply message'
                && $request['context']['message_id'] === 'msg_original_123';
        });
    }

    public function test_it_can_mark_message_as_read()
    {
        Http::fake([
            '*' => Http::response(['success' => true], 200),
        ]);

        $response = $this->client->messages()->markAsRead('msg_123');

        Http::assertSent(function ($request) {
            return $request['messaging_product'] === 'whatsapp'
                && $request['status'] === 'read'
                && $request['message_id'] === 'msg_123';
        });

        $this->assertTrue($response['success']);
    }

    public function test_it_can_show_typing_indicator()
    {
        Http::fake([
            '*' => Http::response(['success' => true], 200),
        ]);

        $response = $this->client->messages()->showTypingIndicator('1234567890');

        Http::assertSent(function ($request) {
            return $request['messaging_product'] === 'whatsapp'
                && $request['to'] === '1234567890'
                && $request['type'] === 'typing_on';
        });

        $this->assertTrue($response['success']);
    }

    public function test_it_can_mark_as_read_and_type()
    {
        Http::fake([
            '*' => Http::response(['success' => true], 200),
        ]);

        $response = $this->client->messages()->markAsReadAndType('msg_123', '1234567890');

        $this->assertArrayHasKey('read', $response);
        $this->assertArrayHasKey('typing', $response);
        $this->assertTrue($response['read']['success']);
        $this->assertTrue($response['typing']['success']);
    }

    public function test_it_throws_exception_on_api_error()
    {
        Http::fake([
            '*' => Http::response(['error' => 'Unauthorized'], 401),
        ]);

        $this->expectException(RequestException::class);

        $this->client->messages()->send('1234567890', 'Hello');
    }

    public function test_it_includes_authorization_header()
    {
        Http::fake([
            '*' => Http::response(['messages' => [['id' => 'wamid.test123']]], 200),
        ]);

        $this->client->messages()->send('1234567890', 'Hello');

        Http::assertSent(function ($request) {
            return $request->hasHeader('Authorization')
                && str_contains($request->header('Authorization')[0], 'test_token');
        });
    }
}
