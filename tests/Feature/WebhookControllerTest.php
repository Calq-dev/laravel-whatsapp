<?php

namespace Calq\WhatsApp\Tests\Feature;

use Calq\WhatsApp\Events\MessageReceivedEvent;
use Calq\WhatsApp\Tests\TestCase;
use Illuminate\Support\Facades\Event;

class WebhookControllerTest extends TestCase
{
    public function test_it_verifies_webhook_successfully()
    {
        $response = $this->call(
            'GET',
            '/whatsapp/webhook',
            [
                'hub.mode' => 'subscribe',
                'hub.verify_token' => 'test_verify_token',
                'hub.challenge' => 'test_challenge_string',
            ]
        );

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/plain; charset=UTF-8');
        $this->assertEquals('test_challenge_string', $response->getContent());
    }

    public function test_it_rejects_verification_with_wrong_token()
    {
        $response = $this->call(
            'GET',
            '/whatsapp/webhook',
            [
                'hub.mode' => 'subscribe',
                'hub.verify_token' => 'wrong_token',
                'hub.challenge' => 'test_challenge_string',
            ]
        );

        $response->assertStatus(403);
        $this->assertEquals('Forbidden', $response->getContent());
    }

    public function test_it_rejects_verification_with_wrong_mode()
    {
        $response = $this->call(
            'GET',
            '/whatsapp/webhook',
            [
                'hub.mode' => 'unsubscribe',
                'hub.verify_token' => 'test_verify_token',
                'hub.challenge' => 'test_challenge_string',
            ]
        );

        $response->assertStatus(403);
    }

    public function test_it_handles_incoming_webhook()
    {
        $payload = [
            'entry' => [
                [
                    'changes' => [
                        [
                            'field' => 'messages',
                            'value' => [
                                'messages' => [
                                    [
                                        'id' => 'msg_123',
                                        'from' => '1234567890',
                                        'type' => 'text',
                                        'text' => ['body' => 'Hello'],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];

        $payloadJson = json_encode($payload);
        $signature = hash_hmac('sha256', $payloadJson, 'test_app_secret');

        $response = $this->postJson('/whatsapp/webhook', $payload, [
            'X-Hub-Signature-256' => 'sha256=' . $signature,
        ]);

        $response->assertStatus(200);
        $this->assertEquals('OK', $response->getContent());
    }

    public function test_it_verifies_signature_when_app_secret_is_configured()
    {
        $payload = ['test' => 'data'];
        $payloadJson = json_encode($payload);
        $secret = 'test_app_secret';
        $signature = hash_hmac('sha256', $payloadJson, $secret);

        $response = $this->postJson('/whatsapp/webhook', $payload, [
            'X-Hub-Signature-256' => 'sha256=' . $signature,
        ]);

        $response->assertStatus(200);
    }

    public function test_it_rejects_invalid_signature()
    {
        $payload = '{"test":"data"}';
        $invalidSignature = 'invalid_signature';

        $response = $this->post('/whatsapp/webhook', [], [
            'X-Hub-Signature-256' => 'sha256=' . $invalidSignature,
            'Content-Type' => 'application/json',
        ]);

        $response->assertStatus(401);
        $this->assertEquals('Unauthorized', $response->getContent());
    }

    public function test_it_rejects_request_without_signature_header()
    {
        $payload = ['test' => 'data'];

        $response = $this->postJson('/whatsapp/webhook', $payload);

        $response->assertStatus(401);
    }

    public function test_it_always_returns_200_after_processing()
    {
        $payload = [
            'entry' => [
                [
                    'changes' => [
                        [
                            'field' => 'messages',
                            'value' => [
                                'messages' => [
                                    ['id' => 'msg_123', 'from' => '123', 'type' => 'text'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];

        $secret = 'test_app_secret';
        $payloadJson = json_encode($payload);
        $signature = hash_hmac('sha256', $payloadJson, $secret);

        $response = $this->postJson('/whatsapp/webhook', $payload, [
            'X-Hub-Signature-256' => 'sha256=' . $signature,
        ]);

        $response->assertStatus(200);
    }

    public function test_it_dispatches_event_when_webhook_received()
    {
        Event::fake();

        $payload = [
            'entry' => [
                [
                    'changes' => [
                        [
                            'field' => 'messages',
                            'value' => [
                                'messages' => [
                                    [
                                        'id' => 'msg_123',
                                        'from' => '1234567890',
                                        'type' => 'text',
                                        'text' => ['body' => 'Hello'],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];

        $secret = 'test_app_secret';
        $payloadJson = json_encode($payload);
        $signature = hash_hmac('sha256', $payloadJson, $secret);

        $this->postJson('/whatsapp/webhook', $payload, [
            'X-Hub-Signature-256' => 'sha256=' . $signature,
        ]);

        Event::assertDispatched(MessageReceivedEvent::class, function ($event) {
            return $event->message->getMessageId() === 'msg_123'
                && $event->message->getFrom() === '1234567890'
                && $event->message->getText() === 'Hello';
        });
    }
}
