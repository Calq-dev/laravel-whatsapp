<?php

namespace Calq\WhatsApp\Webhook;

use Calq\WhatsApp\Events\MessageReceivedEvent;
use Calq\WhatsApp\Events\MessageStatusUpdatedEvent;
use Calq\WhatsApp\Webhook\Events\MessageReceived;
use Calq\WhatsApp\Webhook\Events\MessageStatusUpdated;

class WebhookHandler
{
    /**
     * Handle incoming webhook data.
     */
    public function handle(array $payload): void
    {
        if (!isset($payload['entry'])) {
            return;
        }

        foreach ($payload['entry'] as $entry) {
            if (!isset($entry['changes'])) {
                continue;
            }

            foreach ($entry['changes'] as $change) {
                if ($change['field'] !== 'messages') {
                    continue;
                }

                $value = $change['value'] ?? [];

                // Handle incoming messages
                if (isset($value['messages'])) {
                    foreach ($value['messages'] as $message) {
                        $this->handleMessage($message, $value);
                    }
                }

                // Handle message status updates
                if (isset($value['statuses'])) {
                    foreach ($value['statuses'] as $status) {
                        $this->handleStatus($status, $value);
                    }
                }
            }
        }
    }

    /**
     * Handle a message event.
     */
    protected function handleMessage(array $message, array $metadata): void
    {
        $event = new MessageReceived($message);

        MessageReceivedEvent::dispatch($event, $metadata);
    }

    /**
     * Handle a status update event.
     */
    protected function handleStatus(array $status, array $metadata): void
    {
        $event = new MessageStatusUpdated($status);

        MessageStatusUpdatedEvent::dispatch($event, $metadata);
    }

    /**
     * Verify webhook signature.
     */
    public static function verifySignature(string $signature, string $payload, string $secret): bool
    {
        $expectedSignature = hash_hmac('sha256', $payload, $secret);

        return hash_equals($expectedSignature, $signature);
    }
}
