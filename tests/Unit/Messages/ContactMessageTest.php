<?php

namespace Calq\WhatsApp\Tests\Unit\Messages;

use Calq\WhatsApp\Messages\ContactMessage;
use Calq\WhatsApp\Messages\MessageType;
use Calq\WhatsApp\Tests\TestCase;

class ContactMessageTest extends TestCase
{
    public function test_it_can_create_contact_message()
    {
        $message = ContactMessage::create('John', 'Doe', '+1234567890', 'john@example.com');

        $this->assertInstanceOf(ContactMessage::class, $message);
        $this->assertEquals(MessageType::CONTACTS, $message->getType());
    }

    public function test_it_converts_to_array_with_email()
    {
        $message = ContactMessage::create('John', 'Doe', '+1234567890', 'john@example.com');

        $array = $message->toArray();

        $this->assertIsArray($array);
        $this->assertCount(1, $array);
        $this->assertEquals('John Doe', $array[0]['name']['formatted_name']);
        $this->assertEquals('John', $array[0]['name']['first_name']);
        $this->assertEquals('Doe', $array[0]['name']['last_name']);
        $this->assertEquals('+1234567890', $array[0]['phones'][0]['phone']);
        $this->assertEquals('john@example.com', $array[0]['emails'][0]['email']);
    }

    public function test_it_converts_to_array_without_email()
    {
        $message = ContactMessage::create('John', 'Doe', '+1234567890');

        $array = $message->toArray();

        $this->assertArrayNotHasKey('emails', $array[0]);
    }

    public function test_it_can_add_multiple_contacts()
    {
        $message = new ContactMessage;
        $message->addContact([
            'name' => [
                'formatted_name' => 'John Doe',
                'first_name' => 'John',
            ],
            'phones' => [
                ['phone' => '+1234567890'],
            ],
        ]);
        $message->addContact([
            'name' => [
                'formatted_name' => 'Jane Smith',
                'first_name' => 'Jane',
            ],
            'phones' => [
                ['phone' => '+0987654321'],
            ],
        ]);

        $array = $message->toArray();

        $this->assertCount(2, $array);
    }

    public function test_it_builds_payload_with_contacts_key()
    {
        $message = ContactMessage::create('John', 'Doe', '+1234567890');

        $payload = $message->buildPayload('1234567890');

        $this->assertEquals('whatsapp', $payload['messaging_product']);
        $this->assertEquals('contacts', $payload['type']);
        $this->assertArrayHasKey('contacts', $payload);
        $this->assertArrayNotHasKey('contact', $payload);
    }
}
