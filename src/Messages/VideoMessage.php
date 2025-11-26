<?php

namespace Calq\WhatsApp\Messages;

class VideoMessage extends Message
{
    /**
     * Create a new video message instance.
     *
     * @return void
     */
    public function __construct(
        protected string $id = '',
        protected string $link = '',
        protected ?string $caption = null
    ) {}

    /**
     * Get the message type.
     */
    public function getType(): MessageType
    {
        return MessageType::VIDEO;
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

        return $data;
    }

    /**
     * Create a video message from media ID.
     */
    public static function fromId(string $id, ?string $caption = null): self
    {
        return new self(id: $id, caption: $caption);
    }

    /**
     * Create a video message from URL.
     */
    public static function fromUrl(string $link, ?string $caption = null): self
    {
        return new self(link: $link, caption: $caption);
    }
}
