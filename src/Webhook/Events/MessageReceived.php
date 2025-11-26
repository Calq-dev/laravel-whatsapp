<?php

namespace Calq\WhatsApp\Webhook\Events;

class MessageReceived extends WebhookEvent
{
    /**
     * Get the message ID.
     */
    public function getMessageId(): string
    {
        return $this->getString('id');
    }

    /**
     * Get the sender's phone number.
     */
    public function getFrom(): string
    {
        return $this->getString('from');
    }

    /**
     * Get the timestamp.
     */
    public function getTimestamp(): string
    {
        return $this->getString('timestamp');
    }

    /**
     * Get the message type (text, image, video, etc.).
     */
    public function getType(): string
    {
        return $this->getString('type');
    }

    /**
     * Check if this is a text message.
     */
    public function isText(): bool
    {
        return $this->getType() === 'text';
    }

    /**
     * Get text message body.
     */
    public function getText(): ?string
    {
        $value = $this->getString('text.body');

        return $value !== '' ? $value : null;
    }

    /**
     * Check if this is an image message.
     */
    public function isImage(): bool
    {
        return $this->getType() === 'image';
    }

    /**
     * Get image data.
     *
     * @return array<string, mixed>|null
     */
    public function getImage(): ?array
    {
        return $this->getArray('image');
    }

    /**
     * Check if this is a video message.
     */
    public function isVideo(): bool
    {
        return $this->getType() === 'video';
    }

    /**
     * Get video data.
     *
     * @return array<string, mixed>|null
     */
    public function getVideo(): ?array
    {
        return $this->getArray('video');
    }

    /**
     * Check if this is an audio message.
     */
    public function isAudio(): bool
    {
        return $this->getType() === 'audio';
    }

    /**
     * Get audio data.
     *
     * @return array<string, mixed>|null
     */
    public function getAudio(): ?array
    {
        return $this->getArray('audio');
    }

    /**
     * Check if this is a document message.
     */
    public function isDocument(): bool
    {
        return $this->getType() === 'document';
    }

    /**
     * Get document data.
     *
     * @return array<string, mixed>|null
     */
    public function getDocument(): ?array
    {
        return $this->getArray('document');
    }

    /**
     * Check if this is a location message.
     */
    public function isLocation(): bool
    {
        return $this->getType() === 'location';
    }

    /**
     * Get location data.
     *
     * @return array<string, mixed>|null
     */
    public function getLocation(): ?array
    {
        return $this->getArray('location');
    }

    /**
     * Check if this is a contact message.
     */
    public function isContacts(): bool
    {
        return $this->getType() === 'contacts';
    }

    /**
     * Get contacts data.
     *
     * @return array<string, mixed>|null
     */
    public function getContacts(): ?array
    {
        return $this->getArray('contacts');
    }

    /**
     * Check if this is an interactive message (button/list reply).
     */
    public function isInteractive(): bool
    {
        return $this->getType() === 'interactive';
    }

    /**
     * Get interactive data.
     *
     * @return array<string, mixed>|null
     */
    public function getInteractive(): ?array
    {
        return $this->getArray('interactive');
    }

    /**
     * Check if this is a reaction.
     */
    public function isReaction(): bool
    {
        return $this->getType() === 'reaction';
    }

    /**
     * Get reaction data.
     *
     * @return array<string, mixed>|null
     */
    public function getReaction(): ?array
    {
        return $this->getArray('reaction');
    }

    /**
     * Get the context (if this message is a reply).
     *
     * @return array<string, mixed>|null
     */
    public function getContext(): ?array
    {
        return $this->getArray('context');
    }

    /**
     * Check if this message is a reply to another message.
     */
    public function isReply(): bool
    {
        return $this->get('context') !== null;
    }

    /**
     * Get the message ID that this message is replying to.
     */
    public function getReplyToMessageId(): ?string
    {
        $value = $this->getString('context.id');

        return $value !== '' ? $value : null;
    }
}
