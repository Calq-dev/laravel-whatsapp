<?php

namespace Calq\WhatsApp\Tests\Unit\Messages;

use Calq\WhatsApp\Messages\MessageType;
use Calq\WhatsApp\Messages\TemplateMessage;
use Calq\WhatsApp\Tests\TestCase;

class TemplateMessageTest extends TestCase
{
    public function test_it_can_create_template_message()
    {
        $message = new TemplateMessage('hello_world', 'en_US');

        $this->assertInstanceOf(TemplateMessage::class, $message);
        $this->assertEquals(MessageType::TEMPLATE, $message->getType());
    }

    public function test_it_converts_to_array_with_default_language()
    {
        $message = new TemplateMessage('hello_world');

        $array = $message->toArray();

        $this->assertEquals([
            'name' => 'hello_world',
            'language' => [
                'code' => 'en_US',
            ],
        ], $array);
    }

    public function test_it_can_add_body_parameters()
    {
        $message = new TemplateMessage('welcome_message');
        $message->withBodyParameters(['John', 'Doe']);

        $array = $message->toArray();

        $this->assertArrayHasKey('components', $array);
        $this->assertEquals('body', $array['components'][0]['type']);
        $this->assertCount(2, $array['components'][0]['parameters']);
        $this->assertEquals('John', $array['components'][0]['parameters'][0]['text']);
    }

    public function test_it_can_add_header_parameters()
    {
        $message = new TemplateMessage('welcome_message');
        $message->withHeaderParameters(['Welcome']);

        $array = $message->toArray();

        $this->assertEquals('header', $array['components'][0]['type']);
        $this->assertEquals('Welcome', $array['components'][0]['parameters'][0]['text']);
    }

    public function test_it_can_add_button_parameter()
    {
        $message = new TemplateMessage('welcome_message');
        $message->withButtonParameter(0, 'yes');

        $array = $message->toArray();

        $this->assertEquals('button', $array['components'][0]['type']);
        $this->assertEquals('quick_reply', $array['components'][0]['sub_type']);
        $this->assertEquals(0, $array['components'][0]['index']);
        $this->assertEquals('yes', $array['components'][0]['parameters'][0]['payload']);
    }

    public function test_it_can_add_custom_component()
    {
        $message = new TemplateMessage('custom_template');
        $message->addComponent([
            'type' => 'custom',
            'data' => 'test',
        ]);

        $array = $message->toArray();

        $this->assertCount(1, $array['components']);
        $this->assertEquals('custom', $array['components'][0]['type']);
    }

    public function test_it_builds_payload_correctly()
    {
        $message = new TemplateMessage('hello_world');

        $payload = $message->buildPayload('1234567890');

        $this->assertEquals('whatsapp', $payload['messaging_product']);
        $this->assertEquals('template', $payload['type']);
        $this->assertArrayHasKey('template', $payload);
    }
}
