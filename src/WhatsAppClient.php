<?php

namespace Calq\WhatsApp;

use Calq\WhatsApp\Resources\Media;
use Calq\WhatsApp\Resources\Messages;

class WhatsAppClient
{
    /**
     * The WhatsApp API URL.
     */
    protected string $apiUrl;

    /**
     * The WhatsApp access token.
     */
    protected string $accessToken;

    /**
     * The WhatsApp phone number ID.
     */
    protected string $phoneNumberId;

    /**
     * Create a new WhatsApp client instance.
     *
     * @return void
     */
    public function __construct(array $config = [])
    {
        $defaults = [
            'api_url' => 'https://graph.facebook.com/v24.0',
            'access_token' => '',
            'phone_number_id' => '',
        ];

        $this->setConfig(array_merge($defaults, $config));
    }

    /**
     * Get the Messages resource.
     */
    public function messages(): Messages
    {
        return new Messages($this);
    }

    /**
     * Get the Media resource.
     */
    public function media(): Media
    {
        return new Media($this);
    }

    /**
     * Create a new WhatsApp client with custom configuration.
     */
    public static function make(string $accessToken, string $phoneNumberId, ?string $apiUrl = null): self
    {
        return new self([
            'access_token' => $accessToken,
            'phone_number_id' => $phoneNumberId,
            'api_url' => $apiUrl ?? 'https://graph.facebook.com/v24.0',
        ]);
    }

    /**
     * Set configuration from an array.
     *
     * @return $this
     */
    public function setConfig(array $config): self
    {
        if (isset($config['access_token'])) {
            $this->accessToken = $config['access_token'];
        }

        if (isset($config['phone_number_id'])) {
            $this->phoneNumberId = $config['phone_number_id'];
        }

        if (isset($config['api_url'])) {
            $this->apiUrl = $config['api_url'];
        }

        return $this;
    }

    /**
     * Set the access token.
     *
     * @return $this
     */
    public function setAccessToken(string $token): self
    {
        $this->accessToken = $token;

        return $this;
    }

    /**
     * Set the phone number ID.
     *
     * @return $this
     */
    public function setPhoneNumberId(string $phoneNumberId): self
    {
        $this->phoneNumberId = $phoneNumberId;

        return $this;
    }

    /**
     * Set the API URL.
     *
     * @return $this
     */
    public function setApiUrl(string $apiUrl): self
    {
        $this->apiUrl = $apiUrl;

        return $this;
    }

    /**
     * Get the access token.
     */
    public function getAccessToken(): string
    {
        return $this->accessToken;
    }

    /**
     * Get the API URL.
     */
    public function getApiUrl(): string
    {
        return $this->apiUrl;
    }

    /**
     * Get the phone number ID.
     */
    public function getPhoneNumberId(): string
    {
        return $this->phoneNumberId;
    }
}
