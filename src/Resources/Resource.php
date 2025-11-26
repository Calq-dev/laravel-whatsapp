<?php

namespace Calq\WhatsApp\Resources;

use Calq\WhatsApp\WhatsAppClient;

abstract class Resource
{
    /**
     * Create a new resource instance.
     *
     * @return void
     */
    public function __construct(protected WhatsAppClient $client) {}

    /**
     * Get the WhatsApp client instance.
     */
    protected function client(): WhatsAppClient
    {
        return $this->client;
    }
}
