<?php

namespace Calq\WhatsApp\Messages;

class StickerMessage extends Message
{
    /**
     * Create a new sticker message instance.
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
        return MessageType::STICKER;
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
     * Create a sticker message from media ID.
     */
    public static function fromId(string $id): self
    {
        return new self(id: $id);
    }

    /**
     * Create a sticker message from URL.
     */
    public static function fromUrl(string $link): self
    {
        return new self(link: $link);
    }
}
