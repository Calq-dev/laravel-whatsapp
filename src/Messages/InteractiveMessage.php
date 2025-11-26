<?php

namespace Calq\WhatsApp\Messages;

class InteractiveMessage extends Message
{
    /**
     * The interactive message type.
     */
    protected string $type;

    /**
     * The interactive message data.
     */
    protected array $data;

    /**
     * Create a new interactive message instance.
     *
     * @return void
     */
    protected function __construct(string $type, array $data)
    {
        $this->type = $type;
        $this->data = $data;
    }

    /**
     * Get the message type.
     */
    public function getType(): MessageType
    {
        return MessageType::INTERACTIVE;
    }

    /**
     * Convert the message to an array payload.
     */
    public function toArray(): array
    {
        return [
            'type' => $this->type,
            ...$this->data,
        ];
    }

    /**
     * Create a button interactive message.
     *
     * @param  array  $buttons  Array of buttons [['id' => 'btn1', 'title' => 'Button 1'], ...]
     */
    public static function buttons(string $bodyText, array $buttons, ?string $headerText = null, ?string $footerText = null): self
    {
        $data = [
            'body' => ['text' => $bodyText],
            'action' => [
                'buttons' => array_map(fn ($btn) => [
                    'type' => 'reply',
                    'reply' => [
                        'id' => $btn['id'],
                        'title' => $btn['title'],
                    ],
                ], $buttons),
            ],
        ];

        if ($headerText) {
            $data['header'] = ['type' => 'text', 'text' => $headerText];
        }

        if ($footerText) {
            $data['footer'] = ['text' => $footerText];
        }

        return new self('button', $data);
    }

    /**
     * Create a list interactive message.
     *
     * @param  array  $sections  Array of sections with rows
     */
    public static function list(string $bodyText, string $buttonText, array $sections, ?string $headerText = null, ?string $footerText = null): self
    {
        $data = [
            'body' => ['text' => $bodyText],
            'action' => [
                'button' => $buttonText,
                'sections' => $sections,
            ],
        ];

        if ($headerText) {
            $data['header'] = ['type' => 'text', 'text' => $headerText];
        }

        if ($footerText) {
            $data['footer'] = ['text' => $footerText];
        }

        return new self('list', $data);
    }
}
