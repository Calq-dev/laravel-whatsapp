<?php

namespace Calq\WhatsApp\Messages;

class ContactMessage extends Message
{
    /**
     * The contacts array.
     */
    protected array $contacts = [];

    /**
     * Create a new contact message instance.
     *
     * @return void
     */
    public function __construct(array $contacts = [])
    {
        $this->contacts = $contacts;
    }

    /**
     * Get the message type.
     */
    public function getType(): MessageType
    {
        return MessageType::CONTACTS;
    }

    /**
     * Convert the message to an array payload.
     */
    public function toArray(): array
    {
        return $this->contacts;
    }

    /**
     * Add a contact to the message.
     *
     * @return $this
     */
    public function addContact(array $contact): self
    {
        $this->contacts[] = $contact;

        return $this;
    }

    /**
     * Create a simple contact message.
     */
    public static function create(string $firstName, string $lastName, string $phone, ?string $email = null): self
    {
        $contact = [
            'name' => [
                'formatted_name' => trim("$firstName $lastName"),
                'first_name' => $firstName,
                'last_name' => $lastName,
            ],
            'phones' => [
                [
                    'phone' => $phone,
                    'type' => 'MOBILE',
                ],
            ],
        ];

        if ($email) {
            $contact['emails'] = [
                [
                    'email' => $email,
                    'type' => 'WORK',
                ],
            ];
        }

        return new self([$contact]);
    }

    /**
     * Override buildPayload to handle contacts array structure.
     */
    public function buildPayload(string $to): array
    {
        $payload = [
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $to,
            'type' => 'contacts',
            'contacts' => $this->toArray(),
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
