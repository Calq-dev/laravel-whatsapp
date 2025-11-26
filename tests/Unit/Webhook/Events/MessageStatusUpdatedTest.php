<?php

namespace Calq\WhatsApp\Tests\Unit\Webhook\Events;

use Calq\WhatsApp\Tests\TestCase;
use Calq\WhatsApp\Webhook\Events\MessageStatusUpdated;

class MessageStatusUpdatedTest extends TestCase
{
    public function test_it_can_get_status_data()
    {
        $data = [
            'id' => 'msg_123',
            'recipient_id' => '0987654321',
            'status' => 'delivered',
            'timestamp' => '1234567890',
        ];

        $event = new MessageStatusUpdated($data);

        $this->assertEquals('msg_123', $event->getMessageId());
        $this->assertEquals('0987654321', $event->getRecipientId());
        $this->assertEquals('delivered', $event->getStatus());
        $this->assertEquals('1234567890', $event->getTimestamp());
    }

    public function test_it_identifies_sent_status()
    {
        $event = new MessageStatusUpdated([
            'status' => 'sent',
        ]);

        $this->assertTrue($event->isSent());
        $this->assertFalse($event->isDelivered());
        $this->assertFalse($event->isRead());
        $this->assertFalse($event->isFailed());
    }

    public function test_it_identifies_delivered_status()
    {
        $event = new MessageStatusUpdated([
            'status' => 'delivered',
        ]);

        $this->assertTrue($event->isDelivered());
        $this->assertFalse($event->isSent());
        $this->assertFalse($event->isRead());
        $this->assertFalse($event->isFailed());
    }

    public function test_it_identifies_read_status()
    {
        $event = new MessageStatusUpdated([
            'status' => 'read',
        ]);

        $this->assertTrue($event->isRead());
        $this->assertFalse($event->isSent());
        $this->assertFalse($event->isDelivered());
        $this->assertFalse($event->isFailed());
    }

    public function test_it_identifies_failed_status()
    {
        $event = new MessageStatusUpdated([
            'status' => 'failed',
            'errors' => [
                ['code' => 1234, 'title' => 'Error message'],
            ],
        ]);

        $this->assertTrue($event->isFailed());
        $this->assertFalse($event->isSent());
        $this->assertFalse($event->isDelivered());
        $this->assertFalse($event->isRead());
        $this->assertIsArray($event->getErrors());
        $this->assertEquals(1234, $event->getErrors()[0]['code']);
    }

    public function test_it_can_get_pricing_information()
    {
        $event = new MessageStatusUpdated([
            'status' => 'delivered',
            'pricing' => [
                'pricing_model' => 'CBP',
                'billable' => true,
                'category' => 'business-initiated',
            ],
        ]);

        $pricing = $event->getPricing();

        $this->assertIsArray($pricing);
        $this->assertEquals('CBP', $pricing['pricing_model']);
        $this->assertTrue($pricing['billable']);
    }

    public function test_it_can_get_conversation_information()
    {
        $event = new MessageStatusUpdated([
            'status' => 'sent',
            'conversation' => [
                'id' => 'conv_123',
                'origin' => [
                    'type' => 'business_initiated',
                ],
            ],
        ]);

        $conversation = $event->getConversation();

        $this->assertIsArray($conversation);
        $this->assertEquals('conv_123', $conversation['id']);
        $this->assertEquals('business_initiated', $conversation['origin']['type']);
    }

    public function test_it_returns_null_for_missing_optional_fields()
    {
        $event = new MessageStatusUpdated([
            'status' => 'sent',
        ]);

        $this->assertNull($event->getErrors());
        $this->assertNull($event->getPricing());
        $this->assertNull($event->getConversation());
    }

    public function test_it_can_get_raw_data()
    {
        $data = [
            'id' => 'msg_123',
            'status' => 'delivered',
        ];

        $event = new MessageStatusUpdated($data);

        $this->assertEquals($data, $event->getData());
    }
}
