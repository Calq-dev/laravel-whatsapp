<?php

namespace Calq\WhatsApp\Tests\Unit\Messages;

use Calq\WhatsApp\Messages\LocationMessage;
use Calq\WhatsApp\Messages\MessageType;
use Calq\WhatsApp\Tests\TestCase;

class LocationMessageTest extends TestCase
{
    public function test_it_can_create_location_message()
    {
        $message = new LocationMessage(37.7749, -122.4194, 'San Francisco', '123 Main St');

        $this->assertInstanceOf(LocationMessage::class, $message);
        $this->assertEquals(MessageType::LOCATION, $message->getType());
    }

    public function test_it_converts_to_array_with_all_fields()
    {
        $message = new LocationMessage(37.7749, -122.4194, 'San Francisco', '123 Main St');

        $array = $message->toArray();

        $this->assertEquals([
            'latitude' => 37.7749,
            'longitude' => -122.4194,
            'name' => 'San Francisco',
            'address' => '123 Main St',
        ], $array);
    }

    public function test_it_converts_to_array_with_coordinates_only()
    {
        $message = new LocationMessage(37.7749, -122.4194);

        $array = $message->toArray();

        $this->assertEquals([
            'latitude' => 37.7749,
            'longitude' => -122.4194,
        ], $array);
        $this->assertArrayNotHasKey('name', $array);
        $this->assertArrayNotHasKey('address', $array);
    }

    public function test_it_builds_payload_correctly()
    {
        $message = new LocationMessage(37.7749, -122.4194, 'San Francisco');

        $payload = $message->buildPayload('1234567890');

        $this->assertEquals([
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => '1234567890',
            'type' => 'location',
            'location' => [
                'latitude' => 37.7749,
                'longitude' => -122.4194,
                'name' => 'San Francisco',
            ],
        ], $payload);
    }
}
