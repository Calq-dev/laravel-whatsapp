<?php

namespace Calq\WhatsApp\Messages;

class LocationMessage extends Message
{
    /**
     * Create a new location message instance.
     *
     * @return void
     */
    public function __construct(
        protected float $latitude,
        protected float $longitude,
        protected ?string $name = null,
        protected ?string $address = null
    ) {}

    /**
     * Get the message type.
     */
    public function getType(): MessageType
    {
        return MessageType::LOCATION;
    }

    /**
     * Convert the message to an array payload.
     */
    public function toArray(): array
    {
        $data = [
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
        ];

        if ($this->name) {
            $data['name'] = $this->name;
        }

        if ($this->address) {
            $data['address'] = $this->address;
        }

        return $data;
    }
}
