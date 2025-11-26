<?php

return [

    /*
    |--------------------------------------------------------------------------
    | WhatsApp Business API URL
    |--------------------------------------------------------------------------
    |
    | The base URL for the WhatsApp Business API. By default, this uses
    | Facebook's Graph API v24.0 endpoint.
    |
    */

    'api_url' => env('WHATSAPP_API_URL', 'https://graph.facebook.com/v24.0'),

    /*
    |--------------------------------------------------------------------------
    | Access Token
    |--------------------------------------------------------------------------
    |
    | Your WhatsApp Business API access token. This can be obtained from
    | your Facebook Developer account.
    |
    */

    'access_token' => env('WHATSAPP_ACCESS_TOKEN', ''),

    /*
    |--------------------------------------------------------------------------
    | Phone Number ID
    |--------------------------------------------------------------------------
    |
    | The Phone Number ID associated with your WhatsApp Business account.
    | This is different from your actual phone number.
    |
    */

    'phone_number_id' => env('WHATSAPP_PHONE_NUMBER_ID', ''),

    /*
    |--------------------------------------------------------------------------
    | Webhook Verification Token
    |--------------------------------------------------------------------------
    |
    | A custom token used to verify webhook requests from WhatsApp.
    | You can set this to any random string.
    |
    */

    'webhook_verify_token' => env('WHATSAPP_WEBHOOK_VERIFY_TOKEN', ''),

    /*
    |--------------------------------------------------------------------------
    | App Secret
    |--------------------------------------------------------------------------
    |
    | Your WhatsApp Business App Secret for webhook signature verification.
    | This is optional but highly recommended for security.
    |
    */

    'app_secret' => env('WHATSAPP_APP_SECRET', ''),

    /*
    |--------------------------------------------------------------------------
    | Log Webhooks
    |--------------------------------------------------------------------------
    |
    | Enable logging of incoming webhook payloads for debugging purposes.
    | Set to false in production to reduce log size.
    |
    */

    'log_webhooks' => env('WHATSAPP_LOG_WEBHOOKS', false),

    /*
    |--------------------------------------------------------------------------
    | Webhook Path
    |--------------------------------------------------------------------------
    |
    | The URI path for the webhook endpoint. By default uses '/whatsapp/webhook'.
    | You can customize this to any path you prefer.
    |
    */

    'webhook_path' => env('WHATSAPP_WEBHOOK_PATH', '/whatsapp/webhook'),

    /*
    |--------------------------------------------------------------------------
    | Webhook Middleware
    |--------------------------------------------------------------------------
    |
    | Middleware to apply to webhook routes. By default uses 'api' middleware.
    | You can customize this based on your security requirements.
    |
    */

    'webhook_middleware' => ['api'],

];
