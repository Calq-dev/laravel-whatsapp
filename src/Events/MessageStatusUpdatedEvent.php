<?php

namespace Calq\WhatsApp\Events;

use Calq\WhatsApp\Webhook\Events\MessageStatusUpdated;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageStatusUpdatedEvent
{
    use Dispatchable, SerializesModels;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(
        public MessageStatusUpdated $status,
        public array $metadata
    ) {}
}
