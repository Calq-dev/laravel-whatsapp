<?php

namespace Calq\WhatsApp\Messages;

class TextMessage extends Message
{
    /**
     * Create a new text message instance.
     *
     * @return void
     */
    public function __construct(
        protected string $body,
        protected bool $previewUrl = false
    ) {}

    /**
     * Get the message type.
     */
    public function getType(): MessageType
    {
        return MessageType::TEXT;
    }

    /**
     * Convert the message to an array payload.
     */
    public function toArray(): array
    {
        return [
            'body' => $this->body,
            'preview_url' => $this->previewUrl,
        ];
    }

    /**
     * Enable URL preview
     *
     * @return $this
     */
    public function withPreviewUrl(): self
    {
        $this->previewUrl = true;

        return $this;
    }
}
