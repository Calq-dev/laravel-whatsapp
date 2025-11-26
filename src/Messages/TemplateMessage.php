<?php

namespace Calq\WhatsApp\Messages;

class TemplateMessage extends Message
{
    /**
     * The template components.
     */
    protected array $components = [];

    /**
     * Create a new template message instance.
     *
     * @return void
     */
    public function __construct(
        protected string $name,
        protected string $languageCode = 'en_US'
    ) {}

    /**
     * Get the message type.
     */
    public function getType(): MessageType
    {
        return MessageType::TEMPLATE;
    }

    /**
     * Convert the message to an array payload.
     */
    public function toArray(): array
    {
        $data = [
            'name' => $this->name,
            'language' => [
                'code' => $this->languageCode,
            ],
        ];

        if (!empty($this->components)) {
            $data['components'] = $this->components;
        }

        return $data;
    }

    /**
     * Add a component to the template.
     *
     * @return $this
     */
    public function addComponent(array $component): self
    {
        $this->components[] = $component;

        return $this;
    }

    /**
     * Add body parameters to the template.
     *
     * @return $this
     */
    public function withBodyParameters(array $parameters): self
    {
        $this->components[] = [
            'type' => 'body',
            'parameters' => array_map(fn ($param) => ['type' => 'text', 'text' => $param], $parameters),
        ];

        return $this;
    }

    /**
     * Add header parameters to the template.
     *
     * @return $this
     */
    public function withHeaderParameters(array $parameters): self
    {
        $this->components[] = [
            'type' => 'header',
            'parameters' => array_map(fn ($param) => ['type' => 'text', 'text' => $param], $parameters),
        ];

        return $this;
    }

    /**
     * Add button parameter to the template.
     *
     * @return $this
     */
    public function withButtonParameter(int $index, string $payload): self
    {
        $this->components[] = [
            'type' => 'button',
            'sub_type' => 'quick_reply',
            'index' => $index,
            'parameters' => [
                ['type' => 'payload', 'payload' => $payload],
            ],
        ];

        return $this;
    }
}
