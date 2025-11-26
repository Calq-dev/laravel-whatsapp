<?php

namespace Calq\WhatsApp\Http\Controllers;

use Calq\WhatsApp\Webhook\WebhookHandler;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    /**
     * Handle webhook verification (GET request).
     *
     * WhatsApp sends a verification request when setting up webhooks.
     */
    public function verify(Request $request): Response
    {
        $mode = $request->query('hub.mode');
        $token = $request->query('hub.verify_token');
        $challenge = $request->query('hub.challenge');

        $verifyToken = config('whatsapp.webhook_verify_token');

        if ($mode === 'subscribe' && $token === $verifyToken) {
            Log::info('WhatsApp webhook verified successfully');

            return response($challenge, 200)->header('Content-Type', 'text/plain');
        }

        Log::warning('WhatsApp webhook verification failed', [
            'mode' => $mode,
            'token' => $token,
        ]);

        return response('Forbidden', 403);
    }

    /**
     * Handle incoming webhooks (POST request).
     */
    public function handle(Request $request): Response
    {
        // Verify signature if app secret is configured
        /** @var string|null $appSecret */
        $appSecret = config('whatsapp.app_secret');
        if ($appSecret) {
            $signature = $request->header('X-Hub-Signature-256');

            if (!$signature) {
                Log::warning('WhatsApp webhook missing signature header');

                return response('Unauthorized', 401);
            }

            // Remove 'sha256=' prefix
            $signature = str_replace('sha256=', '', $signature);
            $payload = $request->getContent();

            if (!WebhookHandler::verifySignature($signature, $payload, $appSecret)) {
                Log::warning('WhatsApp webhook signature verification failed');

                return response('Unauthorized', 401);
            }
        }

        /** @var \Illuminate\Support\Fluent<string, mixed>|null $json */
        $json = $request->json();
        /** @var array<string, mixed> $data */
        $data = $json !== null ? $json->all() : [];

        // Log incoming webhook for debugging
        if (config('whatsapp.log_webhooks', false)) {
            Log::info('WhatsApp webhook received', $data);
        }

        try {
            // Get the webhook handler instance from container
            $handler = app(WebhookHandler::class);
            $handler->handle($data);
        } catch (\Exception $e) {
            Log::error('WhatsApp webhook processing error: ' . $e->getMessage(), [
                'exception' => $e,
                'data' => $data,
            ]);
        }

        // Always return 200 OK to acknowledge receipt
        return response('OK', 200);
    }
}
