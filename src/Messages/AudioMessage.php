<?php

namespace Calq\WhatsApp\Messages;

class AudioMessage extends Message
{
    /**
     * Create a new audio message instance.
     *
     * @return void
     */
    public function __construct(
        protected string $id = '',
        protected string $link = ''
    ) {}

    /**
     * Get the message type.
     */
    public function getType(): MessageType
    {
        return MessageType::AUDIO;
    }

    /**
     * Convert the message to an array payload.
     */
    public function toArray(): array
    {
        if ($this->id) {
            return ['id' => $this->id];
        }

        return ['link' => $this->link];
    }

    /**
     * Create an audio message from media ID.
     */
    public static function fromId(string $id): self
    {
        return new self(id: $id);
    }

    /**
     * Create an audio message from URL.
     */
    public static function fromUrl(string $link): self
    {
        return new self(link: $link);
    }
}
