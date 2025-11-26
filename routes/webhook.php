<?php

use Calq\WhatsApp\Http\Controllers\WebhookController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| WhatsApp Webhook Routes
|--------------------------------------------------------------------------
|
| These routes handle incoming WhatsApp webhooks for message events,
| status updates, and webhook verification.
|
*/

$webhookPath = config('whatsapp.webhook_path', '/whatsapp/webhook');

Route::get($webhookPath, [WebhookController::class, 'verify'])
    ->name('whatsapp.webhook.verify');

Route::post($webhookPath, [WebhookController::class, 'handle'])
    ->name('whatsapp.webhook.handle');
