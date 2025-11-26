<?php

namespace Calq\WhatsApp\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \Calq\WhatsApp\Resources\Messages messages()
 * @method static \Calq\WhatsApp\Resources\Media media()
 * @method static \Calq\WhatsApp\WhatsAppClient setAccessToken(string $token)
 * @method static string getAccessToken()
 * @method static string getApiUrl()
 * @method static string getPhoneNumberId()
 *
 * @see \Calq\WhatsApp\WhatsAppClient
 */
class WhatsApp extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        return 'whatsapp';
    }
}
