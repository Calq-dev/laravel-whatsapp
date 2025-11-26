<?php

namespace Calq\WhatsApp\Webhook\Events;

abstract class WebhookEvent
{
    /**
     * The webhook event data.
     */
    protected array $data;

    /**
     * Create a new webhook event instance.
     *
     * @return void
     */
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * Get the raw webhook data.
     */
    public function getData(): array
    {
        return $this->data;
    }

    /**
     * Get a specific value from the data.
     */
    public function get(string $key, mixed $default = null): mixed
    {
        return data_get($this->data, $key, $default);
    }

    /**
     * Get a string value from the data.
     */
    protected function getString(string $key, string $default = ''): string
    {
        $value = data_get($this->data, $key, $default);

        return is_string($value) ? $value : $default;
    }

    /**
     * Get an array value from the data.
     *
     * @return array<string, mixed>|null
     */
    protected function getArray(string $key): ?array
    {
        $value = data_get($this->data, $key);

        return is_array($value) ? $value : null;
    }
}
