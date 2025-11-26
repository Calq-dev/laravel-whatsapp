<?php

namespace Calq\WhatsApp\Resources;

use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class Media extends Resource
{
    /**
     * Upload a media file from a local file path
     *
     * @param  string  $filePath  Path to the file
     * @param  string  $mimeType  MIME type of the file (e.g., 'image/jpeg', 'video/mp4')
     * @param  string|null  $filename  Optional filename
     * @return array Returns media ID and other metadata
     * @throws RequestException
     */
    public function upload(string $filePath, string $mimeType, ?string $filename = null): array
    {
        $fileContents = file_get_contents($filePath);

        if ($fileContents === false) {
            throw new \RuntimeException("Failed to read file: {$filePath}");
        }

        $filename = $filename ?? basename($filePath);

        return $this->uploadContents($fileContents, $mimeType, $filename);
    }

    /**
     * Upload a media file from Laravel Storage
     *
     * @param  string  $path  Path to the file in storage
     * @param  string  $mimeType  MIME type of the file (e.g., 'image/jpeg', 'video/mp4')
     * @param  string|null  $disk  Storage disk name (default: null uses default disk)
     * @param  string|null  $filename  Optional filename
     * @return array Returns media ID and other metadata
     * @throws RequestException
     */
    public function uploadFromStorage(string $path, string $mimeType, ?string $disk = null, ?string $filename = null): array
    {
        $storage = $disk ? Storage::disk($disk) : Storage::disk();
        $fileContents = $storage->get($path);

        if ($fileContents === null) {
            throw new \RuntimeException("Failed to read file from storage: {$path}");
        }

        $filename = $filename ?? basename($path);

        return $this->uploadContents($fileContents, $mimeType, $filename);
    }

    /**
     * Upload file contents directly
     *
     * @param  string  $fileContents  Binary file contents
     * @param  string  $mimeType  MIME type of the file
     * @param  string  $filename  Filename
     * @return array Returns media ID and other metadata
     * @throws RequestException
     */
    protected function uploadContents(string $fileContents, string $mimeType, string $filename): array
    {
        $endpoint = "/{$this->client()->getPhoneNumberId()}/media";

        try {
            $request = Http::withToken($this->client()->getAccessToken())
                ->baseUrl($this->client()->getApiUrl())
                ->attach('file', $fileContents, $filename)
                ->attach('messaging_product', 'whatsapp')
                ->attach('type', $mimeType);

            $response = $request->post($endpoint)->throw();

            /** @var array<string, mixed> */
            return $response->json();
        } catch (RequestException $e) {
            Log::error('WhatsApp Media Upload Error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get media information by ID
     *
     * @throws RequestException
     */
    public function get(string $mediaId): array
    {
        try {
            $response = Http::withToken($this->client()->getAccessToken())
                ->baseUrl($this->client()->getApiUrl())
                ->get("/{$mediaId}")
                ->throw();

            /** @var array<string, mixed> */
            return $response->json();
        } catch (RequestException $e) {
            Log::error('WhatsApp Media Get Error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Download media by URL
     *
     * @param  string  $mediaUrl  The URL returned from get() method
     * @return string Binary content of the media file
     * @throws RequestException
     */
    public function download(string $mediaUrl): string
    {
        try {
            $response = Http::withToken($this->client()->getAccessToken())
                ->get($mediaUrl)
                ->throw();

            return $response->body();
        } catch (RequestException $e) {
            Log::error('WhatsApp Media Download Error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Delete media by ID
     *
     * @throws RequestException
     */
    public function delete(string $mediaId): array
    {
        try {
            $response = Http::withToken($this->client()->getAccessToken())
                ->baseUrl($this->client()->getApiUrl())
                ->delete("/{$mediaId}")
                ->throw();

            /** @var array<string, mixed> */
            return $response->json();
        } catch (RequestException $e) {
            Log::error('WhatsApp Media Delete Error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Upload an image file
     *
     * @throws RequestException
     */
    public function uploadImage(string $filePath, ?string $filename = null): array
    {
        $mimeType = $this->getMimeTypeFromExtension($filePath) ?? 'image/jpeg';

        return $this->upload($filePath, $mimeType, $filename);
    }

    /**
     * Upload a video file
     *
     * @throws RequestException
     */
    public function uploadVideo(string $filePath, ?string $filename = null): array
    {
        $mimeType = $this->getMimeTypeFromExtension($filePath) ?? 'video/mp4';

        return $this->upload($filePath, $mimeType, $filename);
    }

    /**
     * Upload an audio file
     *
     * @throws RequestException
     */
    public function uploadAudio(string $filePath, ?string $filename = null): array
    {
        $mimeType = $this->getMimeTypeFromExtension($filePath) ?? 'audio/mpeg';

        return $this->upload($filePath, $mimeType, $filename);
    }

    /**
     * Upload a document file
     *
     * @throws RequestException
     */
    public function uploadDocument(string $filePath, ?string $filename = null): array
    {
        $mimeType = $this->getMimeTypeFromExtension($filePath) ?? 'application/pdf';

        return $this->upload($filePath, $mimeType, $filename);
    }

    /**
     * Upload an image from Laravel Storage
     *
     * @param  string  $path  Path to the file in storage
     * @param  string|null  $disk  Storage disk name (default: null uses default disk)
     * @param  string|null  $filename  Optional filename
     * @throws RequestException
     */
    public function uploadImageFromStorage(string $path, ?string $disk = null, ?string $filename = null): array
    {
        $mimeType = $this->getMimeTypeFromExtension($path) ?? 'image/jpeg';

        return $this->uploadFromStorage($path, $mimeType, $disk, $filename);
    }

    /**
     * Upload a video from Laravel Storage
     *
     * @param  string  $path  Path to the file in storage
     * @param  string|null  $disk  Storage disk name (default: null uses default disk)
     * @param  string|null  $filename  Optional filename
     * @throws RequestException
     */
    public function uploadVideoFromStorage(string $path, ?string $disk = null, ?string $filename = null): array
    {
        $mimeType = $this->getMimeTypeFromExtension($path) ?? 'video/mp4';

        return $this->uploadFromStorage($path, $mimeType, $disk, $filename);
    }

    /**
     * Upload an audio file from Laravel Storage
     *
     * @param  string  $path  Path to the file in storage
     * @param  string|null  $disk  Storage disk name (default: null uses default disk)
     * @param  string|null  $filename  Optional filename
     * @throws RequestException
     */
    public function uploadAudioFromStorage(string $path, ?string $disk = null, ?string $filename = null): array
    {
        $mimeType = $this->getMimeTypeFromExtension($path) ?? 'audio/mpeg';

        return $this->uploadFromStorage($path, $mimeType, $disk, $filename);
    }

    /**
     * Upload a document from Laravel Storage
     *
     * @param  string  $path  Path to the file in storage
     * @param  string|null  $disk  Storage disk name (default: null uses default disk)
     * @param  string|null  $filename  Optional filename
     * @throws RequestException
     */
    public function uploadDocumentFromStorage(string $path, ?string $disk = null, ?string $filename = null): array
    {
        $mimeType = $this->getMimeTypeFromExtension($path) ?? 'application/pdf';

        return $this->uploadFromStorage($path, $mimeType, $disk, $filename);
    }

    /**
     * Save downloaded media to Laravel Storage
     *
     * @param  string  $mediaUrl  The URL returned from get() method
     * @param  string  $path  Path where to save in storage
     * @param  string|null  $disk  Storage disk name (default: null uses default disk)
     * @throws RequestException
     */
    public function downloadToStorage(string $mediaUrl, string $path, ?string $disk = null): bool
    {
        $content = $this->download($mediaUrl);
        $storage = $disk ? Storage::disk($disk) : Storage::disk();

        return (bool) $storage->put($path, $content);
    }

    /**
     * Get MIME type from file extension
     */
    protected function getMimeTypeFromExtension(string $filePath): ?string
    {
        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

        $mimeTypes = [
            // Images
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',

            // Videos
            'mp4' => 'video/mp4',
            '3gp' => 'video/3gpp',

            // Audio
            'mp3' => 'audio/mpeg',
            'ogg' => 'audio/ogg',
            'amr' => 'audio/amr',
            'aac' => 'audio/aac',
            'm4a' => 'audio/mp4',

            // Documents
            'pdf' => 'application/pdf',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'xls' => 'application/vnd.ms-excel',
            'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'ppt' => 'application/vnd.ms-powerpoint',
            'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'txt' => 'text/plain',
        ];

        return $mimeTypes[$extension] ?? null;
    }
}
