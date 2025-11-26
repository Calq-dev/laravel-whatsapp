<?php

namespace Calq\WhatsApp\Tests\Unit\Webhook\Events;

use Calq\WhatsApp\Tests\TestCase;
use Calq\WhatsApp\Webhook\Events\MessageReceived;

class MessageReceivedTest extends TestCase
{
    public function test_it_can_get_message_data()
    {
        $data = [
            'id' => 'msg_123',
            'from' => '1234567890',
            'timestamp' => '1234567890',
            'type' => 'text',
            'text' => ['body' => 'Hello World'],
        ];

        $event = new MessageReceived($data);

        $this->assertEquals('msg_123', $event->getMessageId());
        $this->assertEquals('1234567890', $event->getFrom());
        $this->assertEquals('1234567890', $event->getTimestamp());
        $this->assertEquals('text', $event->getType());
    }

    public function test_it_identifies_text_messages()
    {
        $event = new MessageReceived([
            'type' => 'text',
            'text' => ['body' => 'Hello'],
        ]);

        $this->assertTrue($event->isText());
        $this->assertFalse($event->isImage());
        $this->assertEquals('Hello', $event->getText());
    }

    public function test_it_identifies_image_messages()
    {
        $event = new MessageReceived([
            'type' => 'image',
            'image' => ['id' => 'img_123', 'caption' => 'Test'],
        ]);

        $this->assertTrue($event->isImage());
        $this->assertFalse($event->isText());
        $this->assertEquals(['id' => 'img_123', 'caption' => 'Test'], $event->getImage());
    }

    public function test_it_identifies_video_messages()
    {
        $event = new MessageReceived([
            'type' => 'video',
            'video' => ['id' => 'vid_123'],
        ]);

        $this->assertTrue($event->isVideo());
        $this->assertEquals(['id' => 'vid_123'], $event->getVideo());
    }

    public function test_it_identifies_audio_messages()
    {
        $event = new MessageReceived([
            'type' => 'audio',
            'audio' => ['id' => 'aud_123'],
        ]);

        $this->assertTrue($event->isAudio());
        $this->assertEquals(['id' => 'aud_123'], $event->getAudio());
    }

    public function test_it_identifies_document_messages()
    {
        $event = new MessageReceived([
            'type' => 'document',
            'document' => ['id' => 'doc_123', 'filename' => 'test.pdf'],
        ]);

        $this->assertTrue($event->isDocument());
        $this->assertEquals(['id' => 'doc_123', 'filename' => 'test.pdf'], $event->getDocument());
    }

    public function test_it_identifies_location_messages()
    {
        $event = new MessageReceived([
            'type' => 'location',
            'location' => ['latitude' => 37.7749, 'longitude' => -122.4194],
        ]);

        $this->assertTrue($event->isLocation());
        $this->assertEquals(['latitude' => 37.7749, 'longitude' => -122.4194], $event->getLocation());
    }

    public function test_it_identifies_contact_messages()
    {
        $event = new MessageReceived([
            'type' => 'contacts',
            'contacts' => [['name' => ['formatted_name' => 'John Doe']]],
        ]);

        $this->assertTrue($event->isContacts());
        $this->assertIsArray($event->getContacts());
    }

    public function test_it_identifies_interactive_messages()
    {
        $event = new MessageReceived([
            'type' => 'interactive',
            'interactive' => ['type' => 'button_reply', 'button_reply' => ['id' => 'btn_1']],
        ]);

        $this->assertTrue($event->isInteractive());
        $this->assertIsArray($event->getInteractive());
    }

    public function test_it_identifies_reaction_messages()
    {
        $event = new MessageReceived([
            'type' => 'reaction',
            'reaction' => ['message_id' => 'msg_123', 'emoji' => '👍'],
        ]);

        $this->assertTrue($event->isReaction());
        $this->assertEquals(['message_id' => 'msg_123', 'emoji' => '👍'], $event->getReaction());
    }

    public function test_it_detects_reply_messages()
    {
        $event = new MessageReceived([
            'type' => 'text',
            'text' => ['body' => 'Reply'],
            'context' => ['id' => 'msg_original_123'],
        ]);

        $this->assertTrue($event->isReply());
        $this->assertEquals('msg_original_123', $event->getReplyToMessageId());
        $this->assertEquals(['id' => 'msg_original_123'], $event->getContext());
    }

    public function test_it_detects_non_reply_messages()
    {
        $event = new MessageReceived([
            'type' => 'text',
            'text' => ['body' => 'Hello'],
        ]);

        $this->assertFalse($event->isReply());
        $this->assertNull($event->getReplyToMessageId());
        $this->assertNull($event->getContext());
    }

    public function test_it_can_get_raw_data()
    {
        $data = [
            'id' => 'msg_123',
            'from' => '1234567890',
            'type' => 'text',
        ];

        $event = new MessageReceived($data);

        $this->assertEquals($data, $event->getData());
    }

    public function test_it_can_get_nested_values()
    {
        $event = new MessageReceived([
            'nested' => [
                'deep' => [
                    'value' => 'test',
                ],
            ],
        ]);

        $this->assertEquals('test', $event->get('nested.deep.value'));
    }

    public function test_it_returns_default_for_missing_values()
    {
        $event = new MessageReceived([]);

        $this->assertEquals('default', $event->get('missing.key', 'default'));
        $this->assertNull($event->get('missing.key'));
    }
}
