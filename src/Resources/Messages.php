<?php

namespace Calq\WhatsApp\Resources;

use Calq\WhatsApp\Messages\Message;
use Calq\WhatsApp\Messages\TextMessage;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Messages extends Resource
{
    /**
     * Send a message.
     *
     * @param  string  $to  Recipient phone number
     * @param  Message|string  $message  Message object or text string
     * @param  string|null  $replyToMessageId  Optional message ID to reply to (contextual reply)
     * @throws RequestException
     */
    public function send(string $to, Message|string $message, ?string $replyToMessageId = null): array
    {
        $endpoint = "/{$this->client()->getPhoneNumberId()}/messages";

        // Convert string to TextMessage for backward compatibility
        if (is_string($message)) {
            $message = new TextMessage($message);
        }

        // Set context if replying to a message
        if ($replyToMessageId) {
            $message->replyTo($replyToMessageId);
        }

        $payload = $message->buildPayload($to);

        try {
            $response = Http::withToken($this->client()->getAccessToken())
                ->baseUrl($this->client()->getApiUrl())
                ->post($endpoint, $payload)
                ->throw();

            /** @var array<string, mixed> */
            return $response->json();
        } catch (RequestException $e) {
            Log::error('WhatsApp API Error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Reply to a specific message (contextual reply).
     *
     * This is a convenience method for sending contextual replies.
     *
     * @param  string  $to  Recipient phone number
     * @param  string  $replyToMessageId  The message ID to reply to
     * @param  Message|string  $message  Message object or text string
     * @throws RequestException
     */
    public function reply(string $to, string $replyToMessageId, Message|string $message): array
    {
        return $this->send($to, $message, $replyToMessageId);
    }

    /**
     * Mark a message as read.
     *
     * @param  string  $messageId  The WhatsApp message ID to mark as read
     * @throws RequestException
     */
    public function markAsRead(string $messageId): array
    {
        $endpoint = "/{$this->client()->getPhoneNumberId()}/messages";

        $payload = [
            'messaging_product' => 'whatsapp',
            'status' => 'read',
            'message_id' => $messageId,
        ];

        try {
            $response = Http::withToken($this->client()->getAccessToken())
                ->baseUrl($this->client()->getApiUrl())
                ->post($endpoint, $payload)
                ->throw();

            /** @var array<string, mixed> */
            return $response->json();
        } catch (RequestException $e) {
            Log::error('WhatsApp Mark as Read Error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Display a typing indicator.
     *
     * The typing indicator will be dismissed once you respond, or after 25 seconds.
     *
     * @param  string  $to  Recipient phone number
     * @throws RequestException
     */
    public function showTypingIndicator(string $to): array
    {
        $endpoint = "/{$this->client()->getPhoneNumberId()}/messages";

        $payload = [
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $to,
            'type' => 'typing_on',
        ];

        try {
            $response = Http::withToken($this->client()->getAccessToken())
                ->baseUrl($this->client()->getApiUrl())
                ->post($endpoint, $payload)
                ->throw();

            /** @var array<string, mixed> */
            return $response->json();
        } catch (RequestException $e) {
            Log::error('WhatsApp Typing Indicator Error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Mark a message as read and show typing indicator.
     *
     * This is a convenience method combining markAsRead and showTypingIndicator.
     *
     * @param  string  $messageId  The WhatsApp message ID to mark as read
     * @param  string  $to  Recipient phone number to show typing indicator
     * @return array Returns both responses ['read' => [...], 'typing' => [...]]
     * @throws RequestException
     */
    public function markAsReadAndType(string $messageId, string $to): array
    {
        return [
            'read' => $this->markAsRead($messageId),
            'typing' => $this->showTypingIndicator($to),
        ];
    }
}
