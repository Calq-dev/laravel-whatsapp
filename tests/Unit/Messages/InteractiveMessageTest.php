<?php

namespace Calq\WhatsApp\Tests\Unit\Messages;

use Calq\WhatsApp\Messages\InteractiveMessage;
use Calq\WhatsApp\Messages\MessageType;
use Calq\WhatsApp\Tests\TestCase;

class InteractiveMessageTest extends TestCase
{
    public function test_it_can_create_button_message()
    {
        $buttons = [
            ['id' => 'btn1', 'title' => 'Button 1'],
            ['id' => 'btn2', 'title' => 'Button 2'],
        ];

        $message = InteractiveMessage::buttons('Choose an option', $buttons);

        $this->assertInstanceOf(InteractiveMessage::class, $message);
        $this->assertEquals(MessageType::INTERACTIVE, $message->getType());
    }

    public function test_it_converts_button_message_to_array()
    {
        $buttons = [
            ['id' => 'btn1', 'title' => 'Button 1'],
            ['id' => 'btn2', 'title' => 'Button 2'],
        ];

        $message = InteractiveMessage::buttons('Choose an option', $buttons, 'Header', 'Footer');

        $array = $message->toArray();

        $this->assertEquals('button', $array['type']);
        $this->assertEquals('Choose an option', $array['body']['text']);
        $this->assertEquals('Header', $array['header']['text']);
        $this->assertEquals('Footer', $array['footer']['text']);
        $this->assertCount(2, $array['action']['buttons']);
        $this->assertEquals('btn1', $array['action']['buttons'][0]['reply']['id']);
        $this->assertEquals('Button 1', $array['action']['buttons'][0]['reply']['title']);
    }

    public function test_it_can_create_list_message()
    {
        $sections = [
            [
                'title' => 'Section 1',
                'rows' => [
                    ['id' => 'row1', 'title' => 'Row 1'],
                    ['id' => 'row2', 'title' => 'Row 2'],
                ],
            ],
        ];

        $message = InteractiveMessage::list('Choose an option', 'View List', $sections);

        $this->assertInstanceOf(InteractiveMessage::class, $message);
    }

    public function test_it_converts_list_message_to_array()
    {
        $sections = [
            [
                'title' => 'Section 1',
                'rows' => [
                    ['id' => 'row1', 'title' => 'Row 1'],
                ],
            ],
        ];

        $message = InteractiveMessage::list('Choose an option', 'View List', $sections, 'Header', 'Footer');

        $array = $message->toArray();

        $this->assertEquals('list', $array['type']);
        $this->assertEquals('Choose an option', $array['body']['text']);
        $this->assertEquals('View List', $array['action']['button']);
        $this->assertEquals($sections, $array['action']['sections']);
    }

    public function test_it_builds_payload_correctly()
    {
        $buttons = [
            ['id' => 'btn1', 'title' => 'Button 1'],
        ];

        $message = InteractiveMessage::buttons('Choose', $buttons);

        $payload = $message->buildPayload('1234567890');

        $this->assertEquals('whatsapp', $payload['messaging_product']);
        $this->assertEquals('interactive', $payload['type']);
        $this->assertArrayHasKey('interactive', $payload);
    }
}
