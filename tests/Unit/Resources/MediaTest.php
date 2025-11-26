<?php

namespace Calq\WhatsApp\Tests\Unit\Resources;

use Calq\WhatsApp\Tests\TestCase;
use Calq\WhatsApp\WhatsAppClient;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class MediaTest extends TestCase
{
    protected WhatsAppClient $client;

    protected function setUp(): void
    {
        parent::setUp();

        $this->client = new WhatsAppClient([
            'api_url' => 'https://graph.facebook.com/v24.0',
            'access_token' => 'test_token',
            'phone_number_id' => '123456789',
        ]);

        Storage::fake('local');
    }

    public function test_it_can_get_media_information()
    {
        Http::fake([
            'https://graph.facebook.com/v24.0/media_123' => Http::response([
                'url' => 'https://example.com/media.jpg',
                'mime_type' => 'image/jpeg',
                'sha256' => 'abc123',
                'file_size' => 12345,
                'id' => 'media_123',
            ], 200),
        ]);

        $response = $this->client->media()->get('media_123');

        $this->assertEquals('https://example.com/media.jpg', $response['url']);
        $this->assertEquals('image/jpeg', $response['mime_type']);
    }

    public function test_it_can_download_media()
    {
        Http::fake([
            'https://example.com/media.jpg' => Http::response('binary_content', 200),
        ]);

        $content = $this->client->media()->download('https://example.com/media.jpg');

        $this->assertEquals('binary_content', $content);
    }

    public function test_it_can_delete_media()
    {
        Http::fake([
            'https://graph.facebook.com/v24.0/media_123' => Http::response([
                'success' => true,
            ], 200),
        ]);

        $response = $this->client->media()->delete('media_123');

        Http::assertSent(function ($request) {
            return $request->method() === 'DELETE'
                && str_contains($request->url(), 'media_123');
        });

        $this->assertTrue($response['success']);
    }

    public function test_it_can_download_to_storage()
    {
        Http::fake([
            'https://example.com/media.jpg' => Http::response('binary_content', 200),
        ]);

        $result = $this->client->media()->downloadToStorage('https://example.com/media.jpg', 'images/test.jpg');

        $this->assertTrue($result);
        Storage::disk('local')->assertExists('images/test.jpg');
        $this->assertEquals('binary_content', Storage::disk('local')->get('images/test.jpg'));
    }

    public function test_it_can_download_to_custom_disk()
    {
        Storage::fake('s3');

        Http::fake([
            'https://example.com/media.jpg' => Http::response('binary_content', 200),
        ]);

        $result = $this->client->media()->downloadToStorage('https://example.com/media.jpg', 'images/test.jpg', 's3');

        $this->assertTrue($result);
        Storage::disk('s3')->assertExists('images/test.jpg');
    }

    public function test_it_detects_mime_type_from_extension()
    {
        $reflection = new \ReflectionClass($this->client->media());
        $method = $reflection->getMethod('getMimeTypeFromExtension');
        $method->setAccessible(true);

        $this->assertEquals('image/jpeg', $method->invoke($this->client->media(), 'test.jpg'));
        $this->assertEquals('image/png', $method->invoke($this->client->media(), 'test.png'));
        $this->assertEquals('video/mp4', $method->invoke($this->client->media(), 'test.mp4'));
        $this->assertEquals('audio/mpeg', $method->invoke($this->client->media(), 'test.mp3'));
        $this->assertEquals('application/pdf', $method->invoke($this->client->media(), 'test.pdf'));
    }

    public function test_it_throws_exception_on_upload_error()
    {
        Http::fake([
            '*' => Http::response(['error' => 'Upload failed'], 400),
        ]);

        $this->expectException(RequestException::class);

        // Create a temporary file for testing
        $tempFile = tempnam(sys_get_temp_dir(), 'test');
        file_put_contents($tempFile, 'test content');

        try {
            $this->client->media()->upload($tempFile, 'image/jpeg');
        } finally {
            unlink($tempFile);
        }
    }

    public function test_it_includes_authorization_header_in_requests()
    {
        Http::fake([
            '*' => Http::response(['id' => 'media_123'], 200),
        ]);

        $this->client->media()->get('media_123');

        Http::assertSent(function ($request) {
            return $request->hasHeader('Authorization')
                && str_contains($request->header('Authorization')[0], 'test_token');
        });
    }
}
