<?php

namespace Calq\WhatsApp\Tests\Unit\Webhook;

use Calq\WhatsApp\Events\MessageReceivedEvent;
use Calq\WhatsApp\Events\MessageStatusUpdatedEvent;
use Calq\WhatsApp\Tests\TestCase;
use Calq\WhatsApp\Webhook\WebhookHandler;
use Illuminate\Support\Facades\Event;

class WebhookHandlerTest extends TestCase
{
    public function test_it_handles_incoming_message_webhook()
    {
        Event::fake();

        $handler = new WebhookHandler;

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

        $handler->handle($payload);

        Event::assertDispatched(MessageReceivedEvent::class, function ($event) {
            return $event->message->getMessageId() === 'msg_123'
                && $event->message->getFrom() === '1234567890'
                && $event->message->isText()
                && $event->message->getText() === 'Hello';
        });
    }

    public function test_it_handles_status_update_webhook()
    {
        Event::fake();

        $handler = new WebhookHandler;

        $payload = [
            'entry' => [
                [
                    'changes' => [
                        [
                            'field' => 'messages',
                            'value' => [
                                'statuses' => [
                                    [
                                        'id' => 'msg_123',
                                        'status' => 'delivered',
                                        'timestamp' => '1234567890',
                                        'recipient_id' => '0987654321',
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];

        $handler->handle($payload);

        Event::assertDispatched(MessageStatusUpdatedEvent::class, function ($event) {
            return $event->status->getMessageId() === 'msg_123'
                && $event->status->isDelivered()
                && !$event->status->isRead();
        });
    }

    public function test_it_ignores_non_message_fields()
    {
        Event::fake();

        $handler = new WebhookHandler;

        $payload = [
            'entry' => [
                [
                    'changes' => [
                        [
                            'field' => 'other_field',
                            'value' => [],
                        ],
                    ],
                ],
            ],
        ];

        $handler->handle($payload);

        Event::assertNotDispatched(MessageReceivedEvent::class);
        Event::assertNotDispatched(MessageStatusUpdatedEvent::class);
    }

    public function test_it_handles_multiple_messages()
    {
        Event::fake();

        $handler = new WebhookHandler;

        $payload = [
            'entry' => [
                [
                    'changes' => [
                        [
                            'field' => 'messages',
                            'value' => [
                                'messages' => [
                                    ['id' => 'msg_1', 'from' => '123', 'type' => 'text'],
                                    ['id' => 'msg_2', 'from' => '456', 'type' => 'text'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];

        $handler->handle($payload);

        Event::assertDispatched(MessageReceivedEvent::class, 2);
    }

    public function test_it_verifies_webhook_signature_correctly()
    {
        $payload = '{"test":"data"}';
        $secret = 'my_secret';
        $expectedSignature = hash_hmac('sha256', $payload, $secret);

        $this->assertTrue(WebhookHandler::verifySignature($expectedSignature, $payload, $secret));
    }

    public function test_it_rejects_invalid_signature()
    {
        $payload = '{"test":"data"}';
        $secret = 'my_secret';
        $invalidSignature = 'invalid_signature';

        $this->assertFalse(WebhookHandler::verifySignature($invalidSignature, $payload, $secret));
    }

    public function test_it_includes_metadata_in_event()
    {
        Event::fake();

        $handler = new WebhookHandler;

        $payload = [
            'entry' => [
                [
                    'changes' => [
                        [
                            'field' => 'messages',
                            'value' => [
                                'messaging_product' => 'whatsapp',
                                'metadata' => [
                                    'display_phone_number' => '1234567890',
                                    'phone_number_id' => '123456',
                                ],
                                'messages' => [
                                    ['id' => 'msg_123', 'from' => '123', 'type' => 'text'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];

        $handler->handle($payload);

        Event::assertDispatched(MessageReceivedEvent::class, function ($event) {
            return isset($event->metadata['messaging_product'])
                && $event->metadata['messaging_product'] === 'whatsapp';
        });
    }

    public function test_it_dispatches_event_for_each_message_and_status()
    {
        Event::fake();

        $handler = new WebhookHandler;

        $payload = [
            'entry' => [
                [
                    'changes' => [
                        [
                            'field' => 'messages',
                            'value' => [
                                'messages' => [
                                    ['id' => 'msg_1', 'from' => '123', 'type' => 'text'],
                                ],
                                'statuses' => [
                                    ['id' => 'msg_2', 'status' => 'delivered'],
                                    ['id' => 'msg_3', 'status' => 'read'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];

        $handler->handle($payload);

        Event::assertDispatched(MessageReceivedEvent::class, 1);
        Event::assertDispatched(MessageStatusUpdatedEvent::class, 2);
    }
}
