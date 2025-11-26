<?php

namespace Calq\WhatsApp\Messages;

class ReactionMessage extends Message
{
    /**
     * Create a new reaction message instance.
     *
     * @return void
     */
    public function __construct(
        protected string $messageId,
        protected string $emoji
    ) {}

    /**
     * Get the message type.
     */
    public function getType(): MessageType
    {
        return MessageType::REACTION;
    }

    /**
     * Convert the message to an array payload.
     */
    public function toArray(): array
    {
        return [
            'message_id' => $this->messageId,
            'emoji' => $this->emoji,
        ];
    }

    /**
     * Remove a reaction from a message.
     */
    public static function remove(string $messageId): self
    {
        return new self($messageId, '');
    }
}
