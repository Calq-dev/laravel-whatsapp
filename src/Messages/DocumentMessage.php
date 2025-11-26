<?php

namespace Calq\WhatsApp\Messages;

class DocumentMessage extends Message
{
    /**
     * Create a new document message instance.
     *
     * @return void
     */
    public function __construct(
        protected string $id = '',
        protected string $link = '',
        protected ?string $caption = null,
        protected ?string $filename = null
    ) {}

    /**
     * Get the message type.
     */
    public function getType(): MessageType
    {
        return MessageType::DOCUMENT;
    }

    /**
     * Convert the message to an array payload.
     */
    public function toArray(): array
    {
        $data = [];

        if ($this->id) {
            $data['id'] = $this->id;
        } elseif ($this->link) {
            $data['link'] = $this->link;
        }

        if ($this->caption) {
            $data['caption'] = $this->caption;
        }

        if ($this->filename) {
            $data['filename'] = $this->filename;
        }

        return $data;
    }

    /**
     * Create a document message from media ID.
     */
    public static function fromId(string $id, ?string $caption = null, ?string $filename = null): self
    {
        return new self(id: $id, caption: $caption, filename: $filename);
    }

    /**
     * Create a document message from URL.
     */
    public static function fromUrl(string $link, ?string $caption = null, ?string $filename = null): self
    {
        return new self(link: $link, caption: $caption, filename: $filename);
    }
}
