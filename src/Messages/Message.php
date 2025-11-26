<?php

namespace Calq\WhatsApp\Messages;

abstract class Message
{
    /**
     * The message ID to reply to (for contextual replies)
     */
    protected ?string $contextMessageId = null;

    /**
     * Get the message type.
     */
    abstract public function getType(): MessageType;

    /**
     * Convert the message to an array payload.
     */
    abstract public function toArray(): array;

    /**
     * Set the message ID to reply to (contextual reply)
     *
     * @param  string  $messageId  The WhatsApp message ID to reply to
     * @return $this
     */
    public function replyTo(string $messageId): static
    {
        $this->contextMessageId = $messageId;

        return $this;
    }

    /**
     * Get the context message ID.
     */
    public function getContextMessageId(): ?string
    {
        return $this->contextMessageId;
    }

    /**
     * Build the complete message payload.
     */
    public function buildPayload(string $to): array
    {
        $payload = [
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $to,
            'type' => $this->getType()->value,
            $this->getType()->value => $this->toArray(),
        ];

        // Add context for contextual replies
        if ($this->contextMessageId) {
            $payload['context'] = [
                'message_id' => $this->contextMessageId,
            ];
        }

        return $payload;
    }
}
