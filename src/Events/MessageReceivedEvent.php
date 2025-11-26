<?php

namespace Calq\WhatsApp\Events;

use Calq\WhatsApp\Webhook\Events\MessageReceived;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageReceivedEvent
{
    use Dispatchable, SerializesModels;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(
        public MessageReceived $message,
        public array $metadata
    ) {}
}
