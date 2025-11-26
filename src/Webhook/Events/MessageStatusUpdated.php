<?php

namespace Calq\WhatsApp\Webhook\Events;

class MessageStatusUpdated extends WebhookEvent
{
    /**
     * Get the message ID.
     */
    public function getMessageId(): string
    {
        return $this->getString('id');
    }

    /**
     * Get the recipient phone number.
     */
    public function getRecipientId(): string
    {
        return $this->getString('recipient_id');
    }

    /**
     * Get the status (sent, delivered, read, failed).
     */
    public function getStatus(): string
    {
        return $this->getString('status');
    }

    /**
     * Get the timestamp.
     */
    public function getTimestamp(): string
    {
        return $this->getString('timestamp');
    }

    /**
     * Check if message was sent.
     */
    public function isSent(): bool
    {
        return $this->getStatus() === 'sent';
    }

    /**
     * Check if message was delivered.
     */
    public function isDelivered(): bool
    {
        return $this->getStatus() === 'delivered';
    }

    /**
     * Check if message was read.
     */
    public function isRead(): bool
    {
        return $this->getStatus() === 'read';
    }

    /**
     * Check if message failed.
     */
    public function isFailed(): bool
    {
        return $this->getStatus() === 'failed';
    }

    /**
     * Get error information (if message failed).
     *
     * @return array<string, mixed>|null
     */
    public function getErrors(): ?array
    {
        return $this->getArray('errors');
    }

    /**
     * Get pricing information.
     *
     * @return array<string, mixed>|null
     */
    public function getPricing(): ?array
    {
        return $this->getArray('pricing');
    }

    /**
     * Get conversation information.
     *
     * @return array<string, mixed>|null
     */
    public function getConversation(): ?array
    {
        return $this->getArray('conversation');
    }
}
