<?php

namespace Calq\WhatsApp\Tests\Unit\Messages;

use Calq\WhatsApp\Messages\MessageType;
use Calq\WhatsApp\Messages\TextMessage;
use Calq\WhatsApp\Tests\TestCase;

class TextMessageTest extends TestCase
{
    public function test_it_can_create_text_message()
    {
        $message = new TextMessage('Hello World');

        $this->assertInstanceOf(TextMessage::class, $message);
        $this->assertEquals(MessageType::TEXT, $message->getType());
    }

    public function test_it_converts_to_array()
    {
        $message = new TextMessage('Hello World');

        $array = $message->toArray();

        $this->assertEquals([
            'body' => 'Hello World',
            'preview_url' => false,
        ], $array);
    }

    public function test_it_can_enable_url_preview()
    {
        $message = new TextMessage('Check out https://example.com');
        $message->withPreviewUrl();

        $array = $message->toArray();

        $this->assertTrue($array['preview_url']);
    }

    public function test_it_builds_payload_correctly()
    {
        $message = new TextMessage('Hello World');

        $payload = $message->buildPayload('1234567890');

        $this->assertEquals([
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => '1234567890',
            'type' => 'text',
            'text' => [
                'body' => 'Hello World',
                'preview_url' => false,
            ],
        ], $payload);
    }

    public function test_it_can_set_reply_context()
    {
        $message = new TextMessage('Reply message');
        $message->replyTo('msg_123');

        $this->assertEquals('msg_123', $message->getContextMessageId());

        $payload = $message->buildPayload('1234567890');

        $this->assertArrayHasKey('context', $payload);
        $this->assertEquals(['message_id' => 'msg_123'], $payload['context']);
    }
}
