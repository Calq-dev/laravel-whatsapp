<?php

namespace Calq\WhatsApp\Tests\Unit\Messages;

use Calq\WhatsApp\Messages\ImageMessage;
use Calq\WhatsApp\Messages\MessageType;
use Calq\WhatsApp\Tests\TestCase;

class ImageMessageTest extends TestCase
{
    public function test_it_can_create_from_id()
    {
        $message = ImageMessage::fromId('media_123', 'Test caption');

        $this->assertInstanceOf(ImageMessage::class, $message);
        $this->assertEquals(MessageType::IMAGE, $message->getType());

        $array = $message->toArray();

        $this->assertEquals([
            'id' => 'media_123',
            'caption' => 'Test caption',
        ], $array);
    }

    public function test_it_can_create_from_url()
    {
        $message = ImageMessage::fromUrl('https://example.com/image.jpg', 'Test caption');

        $array = $message->toArray();

        $this->assertEquals([
            'link' => 'https://example.com/image.jpg',
            'caption' => 'Test caption',
        ], $array);
    }

    public function test_it_can_create_without_caption()
    {
        $message = ImageMessage::fromId('media_123');

        $array = $message->toArray();

        $this->assertEquals(['id' => 'media_123'], $array);
        $this->assertArrayNotHasKey('caption', $array);
    }

    public function test_it_builds_payload_correctly()
    {
        $message = ImageMessage::fromId('media_123', 'Test caption');

        $payload = $message->buildPayload('1234567890');

        $this->assertEquals([
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => '1234567890',
            'type' => 'image',
            'image' => [
                'id' => 'media_123',
                'caption' => 'Test caption',
            ],
        ], $payload);
    }
}
