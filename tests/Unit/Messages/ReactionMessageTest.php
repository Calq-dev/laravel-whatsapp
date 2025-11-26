<?php

namespace Calq\WhatsApp\Tests\Unit\Messages;

use Calq\WhatsApp\Messages\MessageType;
use Calq\WhatsApp\Messages\ReactionMessage;
use Calq\WhatsApp\Tests\TestCase;

class ReactionMessageTest extends TestCase
{
    public function test_it_can_create_reaction_message()
    {
        $message = new ReactionMessage('msg_123', '👍');

        $this->assertInstanceOf(ReactionMessage::class, $message);
        $this->assertEquals(MessageType::REACTION, $message->getType());
    }

    public function test_it_converts_to_array()
    {
        $message = new ReactionMessage('msg_123', '👍');

        $array = $message->toArray();

        $this->assertEquals([
            'message_id' => 'msg_123',
            'emoji' => '👍',
        ], $array);
    }

    public function test_it_can_remove_reaction()
    {
        $message = ReactionMessage::remove('msg_123');

        $array = $message->toArray();

        $this->assertEquals('msg_123', $array['message_id']);
        $this->assertEquals('', $array['emoji']);
    }

    public function test_it_builds_payload_correctly()
    {
        $message = new ReactionMessage('msg_123', '❤️');

        $payload = $message->buildPayload('1234567890');

        $this->assertEquals([
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => '1234567890',
            'type' => 'reaction',
            'reaction' => [
                'message_id' => 'msg_123',
                'emoji' => '❤️',
            ],
        ], $payload);
    }
}
