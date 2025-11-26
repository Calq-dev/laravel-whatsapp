# Laravel WhatsApp

Laravel package for WhatsApp Business API integration using Graph API v24.0.

## Installation

You can install the package via composer:

```bash
composer require calq/laravel-whatsapp
```

## Configuration

Publish the config file:

```bash
php artisan vendor:publish --tag=whatsapp-config
```

Add the following environment variables to your `.env` file:

```env
WHATSAPP_API_URL=https://graph.facebook.com/v24.0
WHATSAPP_ACCESS_TOKEN=your_access_token_here
WHATSAPP_PHONE_NUMBER_ID=your_phone_number_id_here
WHATSAPP_WEBHOOK_VERIFY_TOKEN=your_webhook_verify_token_here
WHATSAPP_WEBHOOK_PATH=/whatsapp/webhook  # Optional: customize webhook path
```

## Usage

### Sending a Text Message

Using the facade:

```php
use Calq\WhatsApp\Facades\WhatsApp;

WhatsApp::messages()->send('1234567890', 'Hello from Laravel!');
```

### Using Dependency Injection

```php
use Calq\WhatsApp\WhatsAppClient;

class YourController extends Controller
{
    public function __construct(protected WhatsAppClient $whatsapp)
    {
    }

    public function sendMessage()
    {
        $this->whatsapp->messages()->send('1234567890', 'Hello!');
    }
}
```

### Using Custom Configuration On The Fly

You can create WhatsApp client instances with custom configuration without modifying your `.env` file:

#### Using the `make()` Factory Method

```php
use Calq\WhatsApp\WhatsAppClient;

// Create client with custom credentials
$client = WhatsAppClient::make(
    accessToken: 'custom_access_token',
    phoneNumberId: '987654321'
);

$client->messages()->send('1234567890', 'Hello with custom config!');

// With custom API URL
$client = WhatsAppClient::make(
    accessToken: 'custom_access_token',
    phoneNumberId: '987654321',
    apiUrl: 'https://custom-api.example.com/v24.0'
);
```

#### Using the Constructor

```php
use Calq\WhatsApp\WhatsAppClient;

$client = new WhatsAppClient([
    'access_token' => 'custom_access_token',
    'phone_number_id' => '987654321',
    'api_url' => 'https://graph.facebook.com/v24.0',
]);

$client->messages()->send('1234567890', 'Hello!');
```

#### Using Fluent Setters (Method Chaining)

```php
use Calq\WhatsApp\WhatsAppClient;

$client = (new WhatsAppClient())
    ->setAccessToken('custom_access_token')
    ->setPhoneNumberId('987654321')
    ->setApiUrl('https://custom-api.example.com');

$client->messages()->send('1234567890', 'Hello!');
```

#### Setting Configuration from Array

Update configuration dynamically using the `setConfig()` method:

```php
use Calq\WhatsApp\WhatsAppClient;

$client = new WhatsAppClient();

// Set full configuration
$client->setConfig([
    'access_token' => 'dynamic_token',
    'phone_number_id' => '123456789',
    'api_url' => 'https://api.example.com',
]);

// Set partial configuration (only updates specified keys)
$client->setConfig([
    'access_token' => 'new_token',
]);

// Supports method chaining
$client->setConfig(['access_token' => 'token'])
       ->messages()
       ->send('1234567890', 'Hello!');
```

**Use Cases:**

- **Multi-tenant applications**: Different WhatsApp Business Accounts per tenant
- **Testing**: Use different credentials for testing environments
- **Multiple accounts**: Handle multiple WhatsApp Business Accounts in the same application

**Example: Multi-tenant Application**

```php
use Calq\WhatsApp\WhatsAppClient;

class WhatsAppService
{
    public function sendToTenant(Tenant $tenant, string $recipient, string $message)
    {
        $client = WhatsAppClient::make(
            accessToken: $tenant->whatsapp_access_token,
            phoneNumberId: $tenant->whatsapp_phone_number_id
        );

        return $client->messages()->send($recipient, $message);
    }
}
```

## Available Resources

### Media

The Media resource handles uploading, retrieving, and managing media files for use in messages.

#### Upload Media

```php
use Calq\WhatsApp\Facades\WhatsApp;

// Upload an image
$result = WhatsApp::media()->uploadImage('/path/to/image.jpg');
$mediaId = $result['id']; // Use this ID in ImageMessage::fromId()

// Upload a video
$result = WhatsApp::media()->uploadVideo('/path/to/video.mp4');

// Upload an audio file
$result = WhatsApp::media()->uploadAudio('/path/to/audio.mp3');

// Upload a document
$result = WhatsApp::media()->uploadDocument('/path/to/document.pdf');

// Upload with custom MIME type
$result = WhatsApp::media()->upload('/path/to/file', 'image/png', 'custom-name.png');
```

#### Upload Media from Laravel Storage

```php
use Calq\WhatsApp\Facades\WhatsApp;

// Upload from default storage disk
$result = WhatsApp::media()->uploadImageFromStorage('photos/avatar.jpg');
$mediaId = $result['id'];

// Upload from specific disk (e.g., S3)
$result = WhatsApp::media()->uploadImageFromStorage('photos/avatar.jpg', 's3');

// Upload video from storage
$result = WhatsApp::media()->uploadVideoFromStorage('videos/promo.mp4', 'public');

// Upload audio from storage
$result = WhatsApp::media()->uploadAudioFromStorage('audio/voice-note.mp3');

// Upload document from storage
$result = WhatsApp::media()->uploadDocumentFromStorage('documents/report.pdf', 's3');

// Upload from storage with custom MIME type
$result = WhatsApp::media()->uploadFromStorage(
    'files/custom.bin',
    'application/octet-stream',
    's3',
    'custom-filename.bin'
);
```

#### Get Media Information

```php
// Get media metadata by ID
$mediaInfo = WhatsApp::media()->get('media_id');
// Returns: ['url' => '...', 'mime_type' => '...', 'sha256' => '...', 'file_size' => ...]
```

#### Download Media

```php
// Download media by URL to memory
$mediaInfo = WhatsApp::media()->get('media_id');
$binaryContent = WhatsApp::media()->download($mediaInfo['url']);

// Save to local file
file_put_contents('/path/to/save/file.jpg', $binaryContent);

// Download directly to Laravel Storage
$mediaInfo = WhatsApp::media()->get('media_id');
WhatsApp::media()->downloadToStorage($mediaInfo['url'], 'received/image.jpg');

// Download to specific storage disk
WhatsApp::media()->downloadToStorage($mediaInfo['url'], 'received/image.jpg', 's3');
```

#### Delete Media

```php
// Delete media by ID
$result = WhatsApp::media()->delete('media_id');
```

#### Complete Media Workflow Examples

**Using Local File Path:**
```php
use Calq\WhatsApp\Facades\WhatsApp;
use Calq\WhatsApp\Messages\ImageMessage;

// 1. Upload the image
$uploadResult = WhatsApp::media()->uploadImage('/path/to/photo.jpg');
$mediaId = $uploadResult['id'];

// 2. Send the image using the media ID
$image = ImageMessage::fromId($mediaId, 'Check out this photo!');
WhatsApp::messages()->send('1234567890', $image);

// 3. Later, you can delete the media if needed
WhatsApp::media()->delete($mediaId);
```

**Using Laravel Storage:**
```php
use Calq\WhatsApp\Facades\WhatsApp;
use Calq\WhatsApp\Messages\ImageMessage;
use Illuminate\Http\Request;

// Upload from user request
public function sendPhoto(Request $request)
{
    // 1. Store uploaded file to storage
    $path = $request->file('photo')->store('whatsapp/uploads', 's3');

    // 2. Upload to WhatsApp from storage
    $uploadResult = WhatsApp::media()->uploadImageFromStorage($path, 's3');
    $mediaId = $uploadResult['id'];

    // 3. Send the image
    $image = ImageMessage::fromId($mediaId, 'Your photo is here!');
    WhatsApp::messages()->send('1234567890', $image);

    // 4. Delete the media from WhatsApp (optional)
    WhatsApp::media()->delete($mediaId);

    // 5. Delete from your storage (optional)
    Storage::disk('s3')->delete($path);
}

// Download received media to storage
public function downloadMedia($mediaId)
{
    $mediaInfo = WhatsApp::media()->get($mediaId);

    // Download and save to storage
    WhatsApp::media()->downloadToStorage(
        $mediaInfo['url'],
        'whatsapp/received/' . $mediaId . '.jpg',
        's3'
    );
}
```

### Messages

The Messages resource provides methods to send different types of WhatsApp messages.

#### Text Messages

```php
use Calq\WhatsApp\Facades\WhatsApp;
use Calq\WhatsApp\Messages\TextMessage;

// Simple text message (backward compatible)
WhatsApp::messages()->send('1234567890', 'Hello from Laravel!');

// Text message with URL preview
$message = new TextMessage('Check this out: https://example.com');
$message->withPreviewUrl();
WhatsApp::messages()->send('1234567890', $message);
```

#### Media Messages

```php
use Calq\WhatsApp\Messages\ImageMessage;
use Calq\WhatsApp\Messages\VideoMessage;
use Calq\WhatsApp\Messages\AudioMessage;
use Calq\WhatsApp\Messages\DocumentMessage;
use Calq\WhatsApp\Messages\StickerMessage;

// Send an image from URL
$image = ImageMessage::fromUrl('https://example.com/image.jpg', 'Optional caption');
WhatsApp::messages()->send('1234567890', $image);

// Send an image from media ID
$image = ImageMessage::fromId('media_id', 'Optional caption');
WhatsApp::messages()->send('1234567890', $image);

// Send a video
$video = VideoMessage::fromUrl('https://example.com/video.mp4', 'Video caption');
WhatsApp::messages()->send('1234567890', $video);

// Send an audio file
$audio = AudioMessage::fromUrl('https://example.com/audio.mp3');
WhatsApp::messages()->send('1234567890', $audio);

// Send a document
$document = DocumentMessage::fromUrl(
    'https://example.com/document.pdf',
    'Document caption',
    'document.pdf'
);
WhatsApp::messages()->send('1234567890', $document);

// Send a sticker
$sticker = StickerMessage::fromId('sticker_media_id');
WhatsApp::messages()->send('1234567890', $sticker);
```

#### Location Messages

```php
use Calq\WhatsApp\Messages\LocationMessage;

$location = new LocationMessage(
    latitude: -23.5505,
    longitude: -46.6333,
    name: 'São Paulo',
    address: 'São Paulo, Brazil'
);
WhatsApp::messages()->send('1234567890', $location);
```

#### Contact Messages

```php
use Calq\WhatsApp\Messages\ContactMessage;

// Simple contact
$contact = ContactMessage::create('John', 'Doe', '+1234567890', 'john@example.com');
WhatsApp::messages()->send('1234567890', $contact);

// Custom contact with more fields
$contact = new ContactMessage([
    [
        'name' => [
            'formatted_name' => 'Jane Doe',
            'first_name' => 'Jane',
            'last_name' => 'Doe',
        ],
        'phones' => [
            ['phone' => '+1234567890', 'type' => 'MOBILE'],
            ['phone' => '+0987654321', 'type' => 'WORK'],
        ],
        'emails' => [
            ['email' => 'jane@example.com', 'type' => 'WORK'],
        ],
    ],
]);
WhatsApp::messages()->send('1234567890', $contact);
```

#### Interactive Messages

```php
use Calq\WhatsApp\Messages\InteractiveMessage;

// Button message (up to 3 buttons)
$buttons = InteractiveMessage::buttons(
    bodyText: 'Choose an option:',
    buttons: [
        ['id' => 'option1', 'title' => 'Option 1'],
        ['id' => 'option2', 'title' => 'Option 2'],
        ['id' => 'option3', 'title' => 'Option 3'],
    ],
    headerText: 'Menu',
    footerText: 'Powered by WhatsApp'
);
WhatsApp::messages()->send('1234567890', $buttons);

// List message
$list = InteractiveMessage::list(
    bodyText: 'Select a product:',
    buttonText: 'View Products',
    sections: [
        [
            'title' => 'Electronics',
            'rows' => [
                ['id' => 'product1', 'title' => 'Laptop', 'description' => '$999'],
                ['id' => 'product2', 'title' => 'Phone', 'description' => '$599'],
            ],
        ],
        [
            'title' => 'Accessories',
            'rows' => [
                ['id' => 'product3', 'title' => 'Headphones', 'description' => '$99'],
            ],
        ],
    ],
    headerText: 'Our Products'
);
WhatsApp::messages()->send('1234567890', $list);
```

#### Template Messages

```php
use Calq\WhatsApp\Messages\TemplateMessage;

// Simple template
$template = new TemplateMessage('hello_world', 'en_US');
WhatsApp::messages()->send('1234567890', $template);

// Template with parameters
$template = new TemplateMessage('order_confirmation', 'en_US');
$template->withBodyParameters(['John', 'Order #12345', '$99.99']);
WhatsApp::messages()->send('1234567890', $template);

// Template with header and button
$template = new TemplateMessage('promotional_offer', 'en_US');
$template->withHeaderParameters(['50% OFF'])
         ->withBodyParameters(['John', 'December 31'])
         ->withButtonParameter(0, 'view_offer');
WhatsApp::messages()->send('1234567890', $template);
```

#### Reaction Messages

```php
use Calq\WhatsApp\Messages\ReactionMessage;

// React to a message
$reaction = new ReactionMessage('message_id_to_react_to', '👍');
WhatsApp::messages()->send('1234567890', $reaction);

// Remove a reaction
$reaction = ReactionMessage::remove('message_id');
WhatsApp::messages()->send('1234567890', $reaction);
```

#### Typing Indicators & Read Receipts

Display typing indicators to show you're preparing a response, and mark messages as read. The typing indicator automatically dismisses after you send a response or after 25 seconds.

```php
use Calq\WhatsApp\Facades\WhatsApp;

// Mark a message as read
WhatsApp::messages()->markAsRead('whatsapp_message_id');

// Show typing indicator
WhatsApp::messages()->showTypingIndicator('1234567890');

// Mark as read AND show typing indicator (recommended)
WhatsApp::messages()->markAsReadAndType('whatsapp_message_id', '1234567890');
```

**Real-world example with webhook handling:**

```php
use Calq\WhatsApp\Facades\WhatsApp;
use Calq\WhatsApp\Messages\TextMessage;

public function handleWebhook(Request $request)
{
    $data = $request->input('entry.0.changes.0.value');

    // Check if this is a message event
    if (isset($data['messages'][0])) {
        $message = $data['messages'][0];
        $messageId = $message['id'];
        $from = $message['from'];
        $text = $message['text']['body'] ?? '';

        // 1. Mark as read and show typing indicator
        WhatsApp::messages()->markAsReadAndType($messageId, $from);

        // 2. Process the message (e.g., call AI, query database, etc.)
        $response = $this->processMessage($text);

        // 3. Send the response (typing indicator automatically dismisses)
        WhatsApp::messages()->send($from, $response);
    }
}
```

**Best practices:**
- Only show typing indicators if you're actually going to respond
- Use `markAsReadAndType()` when receiving messages to provide good UX
- The typing indicator lasts maximum 25 seconds
- If processing takes longer than 25 seconds, you may want to send an intermediate message

#### Contextual Replies (Quoting Messages)

Send messages as contextual replies to quote a previous message. This displays the quoted message in a bubble above your response, making it clear which message you're replying to.

```php
use Calq\WhatsApp\Facades\WhatsApp;
use Calq\WhatsApp\Messages\TextMessage;

// Method 1: Using the reply() method (recommended)
WhatsApp::messages()->reply('1234567890', 'wamid.xxxxx', 'Thanks for your message!');

// Method 2: Using send() with replyToMessageId parameter
WhatsApp::messages()->send('1234567890', 'Got it!', 'wamid.xxxxx');

// Method 3: Using the replyTo() method on message objects
$message = new TextMessage('I agree with you!');
$message->replyTo('wamid.xxxxx');
WhatsApp::messages()->send('1234567890', $message);
```

**Works with all message types except reactions and templates:**

```php
use Calq\WhatsApp\Messages\ImageMessage;
use Calq\WhatsApp\Messages\LocationMessage;

// Reply with an image
$image = ImageMessage::fromUrl('https://example.com/photo.jpg', 'Here is the photo you asked for');
$image->replyTo('wamid.xxxxx');
WhatsApp::messages()->send('1234567890', $image);

// Reply with a location
$location = new LocationMessage(-23.5505, -46.6333, 'São Paulo', 'Brazil');
WhatsApp::messages()->reply('1234567890', 'wamid.xxxxx', $location);
```

**Real-world webhook example with contextual reply:**

```php
public function handleWebhook(Request $request)
{
    $data = $request->input('entry.0.changes.0.value');

    if (isset($data['messages'][0])) {
        $incomingMessage = $data['messages'][0];
        $messageId = $incomingMessage['id'];
        $from = $incomingMessage['from'];
        $text = $incomingMessage['text']['body'] ?? '';

        // Mark as read and show typing
        WhatsApp::messages()->markAsReadAndType($messageId, $from);

        // Process and reply contextually
        if (str_contains(strtolower($text), 'help')) {
            // Reply to their message with help info
            WhatsApp::messages()->reply(
                $from,
                $messageId,
                "Sure! Here's what I can help you with:\n1. Orders\n2. Support\n3. FAQs"
            );
        } else {
            // Regular response
            $response = $this->processMessage($text);
            WhatsApp::messages()->reply($from, $messageId, $response);
        }
    }
}
```

**Limitations:**
- Cannot use contextual replies with reaction messages or template messages
- The quoted bubble won't appear if the original message was deleted or moved to long-term storage (after 30 days)
- On KaiOS devices, the bubble may not appear for some media types

## Webhooks

The package provides a complete webhook handling system for receiving and processing WhatsApp events.

### Configuration

Add the following to your `.env` file:

```env
WHATSAPP_WEBHOOK_VERIFY_TOKEN=your_random_token_here
WHATSAPP_APP_SECRET=your_app_secret_here
WHATSAPP_LOG_WEBHOOKS=false
```

### Webhook URL

The package automatically registers webhook routes at `/whatsapp/webhook` by default:

- **Verification (GET)**: `https://yourdomain.com/whatsapp/webhook`
- **Events (POST)**: `https://yourdomain.com/whatsapp/webhook`

Configure this URL in your WhatsApp Business App settings on the Meta Developer Portal.

#### Customizing Webhook Path

You can customize the webhook path by setting the `WHATSAPP_WEBHOOK_PATH` environment variable:

```env
WHATSAPP_WEBHOOK_PATH=/custom/webhook/path
```

Or in your published `config/whatsapp.php`:

```php
'webhook_path' => '/custom/webhook/path',
```

The routes will then be available at:
- `https://yourdomain.com/custom/webhook/path`

### Handling Webhook Events

The package uses Laravel's event system to handle incoming webhooks. Listen for events in your `EventServiceProvider` or use inline event listeners.

#### Using Event Listeners (Recommended)

Create event listeners using artisan:

```bash
php artisan make:listener HandleWhatsAppMessage
php artisan make:listener HandleWhatsAppMessageStatus
```

Register them in your `EventServiceProvider`:

```php
use Calq\WhatsApp\Events\MessageReceivedEvent;
use Calq\WhatsApp\Events\MessageStatusUpdatedEvent;
use App\Listeners\HandleWhatsAppMessage;
use App\Listeners\HandleWhatsAppMessageStatus;

protected $listen = [
    MessageReceivedEvent::class => [
        HandleWhatsAppMessage::class,
    ],
    MessageStatusUpdatedEvent::class => [
        HandleWhatsAppMessageStatus::class,
    ],
];
```

Then implement your listener classes:

```php
namespace App\Listeners;

use Calq\WhatsApp\Events\MessageReceivedEvent;

class HandleWhatsAppMessage
{
    public function handle(MessageReceivedEvent $event): void
    {
        $message = $event->message;
        $metadata = $event->metadata;

        $from = $message->getFrom();
        $messageId = $message->getMessageId();

        if ($message->isText()) {
            $text = $message->getText();
            // Process text message
        } elseif ($message->isImage()) {
            $image = $message->getImage();
            // Process image message
        }
    }
}
```

```php
namespace App\Listeners;

use Calq\WhatsApp\Events\MessageStatusUpdatedEvent;

class HandleWhatsAppMessageStatus
{
    public function handle(MessageStatusUpdatedEvent $event): void
    {
        $status = $event->status;
        $metadata = $event->metadata;

        $messageId = $status->getMessageId();

        if ($status->isDelivered()) {
            // Message was delivered
        } elseif ($status->isRead()) {
            // Message was read
        } elseif ($status->isFailed()) {
            $errors = $status->getErrors();
            // Handle failed message
        }
    }
}
```

#### Using Inline Event Listeners

Alternatively, register listeners in your `AppServiceProvider`:

```php
use Illuminate\Support\Facades\Event;
use Calq\WhatsApp\Events\MessageReceivedEvent;
use Calq\WhatsApp\Events\MessageStatusUpdatedEvent;

public function boot()
{
    // Handle incoming messages
    Event::listen(MessageReceivedEvent::class, function (MessageReceivedEvent $event) {
        $message = $event->message;
        $metadata = $event->metadata;

        $from = $message->getFrom();
        $messageId = $message->getMessageId();

        if ($message->isText()) {
            $text = $message->getText();
            // Process text message
        } elseif ($message->isImage()) {
            $image = $message->getImage();
            // Process image message
        }
    });

    // Handle message status updates
    Event::listen(MessageStatusUpdatedEvent::class, function (MessageStatusUpdatedEvent $event) {
        $status = $event->status;
        $messageId = $status->getMessageId();

        if ($status->isDelivered()) {
            // Message was delivered
        } elseif ($status->isRead()) {
            // Message was read
        } elseif ($status->isFailed()) {
            $errors = $status->getErrors();
            // Handle failed message
        }
    });
}
```

### MessageReceived Event Methods

```php
// Basic info
$event->getMessageId();      // Get message ID
$event->getFrom();            // Get sender's phone number
$event->getTimestamp();       // Get message timestamp
$event->getType();            // Get message type (text, image, video, etc.)

// Check message type
$event->isText();             // Is text message?
$event->isImage();            // Is image message?
$event->isVideo();            // Is video message?
$event->isAudio();            // Is audio message?
$event->isDocument();         // Is document message?
$event->isLocation();         // Is location message?
$event->isContacts();         // Is contact message?
$event->isInteractive();      // Is interactive message (button/list)?
$event->isReaction();         // Is reaction message?

// Get message content
$event->getText();            // Get text content
$event->getImage();           // Get image data
$event->getVideo();           // Get video data
$event->getAudio();           // Get audio data
$event->getDocument();        // Get document data
$event->getLocation();        // Get location data
$event->getContacts();        // Get contacts data
$event->getInteractive();     // Get interactive data
$event->getReaction();        // Get reaction data

// Context (replies)
$event->isReply();            // Is this a reply to another message?
$event->getContext();         // Get context data
$event->getReplyToMessageId(); // Get message ID being replied to
```

### MessageStatusUpdated Event Methods

```php
$event->getMessageId();       // Get message ID
$event->getRecipientId();     // Get recipient's phone number
$event->getStatus();          // Get status (sent, delivered, read, failed)
$event->getTimestamp();       // Get status timestamp

// Check status
$event->isSent();             // Was sent?
$event->isDelivered();        // Was delivered?
$event->isRead();             // Was read?
$event->isFailed();           // Did it fail?

// Additional info
$event->getErrors();          // Get error info (if failed)
$event->getPricing();         // Get pricing info
$event->getConversation();    // Get conversation info
```

### Complete Webhook Example

Create a listener class for handling incoming messages:

```php
namespace App\Listeners;

use Calq\WhatsApp\Events\MessageReceivedEvent;
use Calq\WhatsApp\Facades\WhatsApp;

class HandleWhatsAppMessage
{
    public function handle(MessageReceivedEvent $event): void
    {
        $message = $event->message;
        $metadata = $event->metadata;

        $from = $message->getFrom();
        $messageId = $message->getMessageId();

        // Mark as read and show typing
        WhatsApp::messages()->markAsReadAndType($messageId, $from);

        if ($message->isText()) {
            $text = $message->getText();

            // Simple echo bot
            WhatsApp::messages()->reply($from, $messageId, "You said: $text");
        } elseif ($message->isImage()) {
            $image = $message->getImage();
            $mediaId = $image['id'];

            // Download the image
            $mediaInfo = WhatsApp::media()->get($mediaId);
            WhatsApp::media()->downloadToStorage($mediaInfo['url'], "received/{$mediaId}.jpg");

            // Reply
            WhatsApp::messages()->reply($from, $messageId, "Got your image!");
        } elseif ($message->isInteractive()) {
            $interactive = $message->getInteractive();
            $buttonId = $interactive['button_reply']['id'] ?? null;

            if ($buttonId) {
                WhatsApp::messages()->reply($from, $messageId, "You clicked: $buttonId");
            }
        }
    }
}
```

Create another listener for tracking message status:

```php
namespace App\Listeners;

use Calq\WhatsApp\Events\MessageStatusUpdatedEvent;
use Illuminate\Support\Facades\Log;

class HandleWhatsAppMessageStatus
{
    public function handle(MessageStatusUpdatedEvent $event): void
    {
        $status = $event->status;

        if ($status->isRead()) {
            Log::info("Message {$status->getMessageId()} was read by {$status->getRecipientId()}");
        }
    }
}
```

Register both listeners in your `EventServiceProvider`:

```php
use Calq\WhatsApp\Events\MessageReceivedEvent;
use Calq\WhatsApp\Events\MessageStatusUpdatedEvent;
use App\Listeners\HandleWhatsAppMessage;
use App\Listeners\HandleWhatsAppMessageStatus;

protected $listen = [
    MessageReceivedEvent::class => [
        HandleWhatsAppMessage::class,
    ],
    MessageStatusUpdatedEvent::class => [
        HandleWhatsAppMessageStatus::class,
    ],
];
```

### Security

The package automatically verifies webhook signatures using your App Secret. Make sure to set `WHATSAPP_APP_SECRET` in your `.env` file for production environments.

### Debugging

Enable webhook logging for debugging:

```env
WHATSAPP_LOG_WEBHOOKS=true
```

This will log all incoming webhook payloads to your Laravel logs.

## Testing

Run the test suite:

```bash
composer test
```

Run static analysis with Larastan (PHPStan Level 9):

```bash
composer stan
```

Run code formatting:

```bash
composer format
```

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
