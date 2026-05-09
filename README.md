# WhatsApp Bevatel provider

PHP helpers for sending template messages through the [Bevatel](https://bevatel.com/) WhatsApp API from Laravel (or any app using Laravel’s HTTP client and config).

## Requirements

- PHP `^8.1`
- Laravel `^9` … `^12` (package depends on `illuminate/support` and `illuminate/http`)

## Installation

```bash
composer require ahmedtaha-dev/whatsapp-bevatel-provider
```

## Configuration

### Environment variables

Set these in `.env` (or your runtime):

| Variable | Description |
|----------|-------------|
| `BEVATEL_ACCOUNT_ID` | Account identifier sent as `api_account_id` |
| `BEVATEL_ACCESS_TOKEN` | Token sent as `api_access_token` |
| `BEVATEL_URL` | Full URL of the Bevatel WhatsApp send endpoint (POST) |

### Publish config (optional)

```bash
php artisan vendor:publish --tag=whatsapp-config
```

This copies `config/whatsapp.php`, which reads the same env keys above.

### Register the service provider

The package does not declare Laravel auto-discovery. Register it manually:

**Laravel 11+** — in `bootstrap/providers.php`:

```php
AhmedTaha\WhatsAppBevatel\WhatsAppServiceProvider::class,
```

**Laravel 9–10** — in `config/app.php` under `providers`:

```php
AhmedTaha\WhatsAppBevatel\WhatsAppServiceProvider::class,
```

Optional: register the facade alias in `config/app.php` (`aliases`) so you can call `WhatsApp::message()` instead of resolving `WhatsappService` manually:

```php
'WhatsApp' => AhmedTaha\WhatsAppBevatel\Facades\WhatsApp::class,
```

## Usage

Build a template payload with `WhatsappMessageBuilder`, then call `send()` to POST JSON to `BEVATEL_URL` with the headers Bevatel expects (`api_account_id`, `api_access_token`, `Content-Type: application/json`).

### Minimal example (template + phone + inbox)

```php
use AhmedTaha\WhatsAppBevatel\Enums\WhatsappTemplateLanguage;
use AhmedTaha\WhatsAppBevatel\WhatsappService;

/** @var WhatsappService $whatsapp */
$whatsapp = app(WhatsappService::class);

$response = $whatsapp->message()
    ->setInboxId('your-inbox-id')
    ->setPhone('966501234567')
    ->setTemplate('your_template_name', WhatsappTemplateLanguage::EnUs)
    ->send();

if ($response->successful()) {
    // handle success
} else {
    // $response->status(), $response->body(), etc.
}
```

### Body parameters

Map template body placeholders to the API shape your Bevatel template expects (often an array of parameter objects):

```php
$whatsapp->message()
    ->setInboxId('...')
    ->setPhone('...')
    ->setTemplate('order_update', WhatsappTemplateLanguage::Ar)
    ->setBody([
        // structure must match Bevatel / your approved template
    ])
    ->send();
```

### Header and media

```php
use AhmedTaha\WhatsAppBevatel\Enums\WhatsappMediaType;

$whatsapp->message()
    // ...
    ->setHeader([ /* header parameters */ ])
    ->setMedia(
        'https://example.com/file.pdf',
        WhatsappMediaType::Document,
        'invoice.pdf'
    )
    ->send();
```

### Buttons

Each `addButton()` sets one button (index increments automatically):

```php
use AhmedTaha\WhatsAppBevatel\Enums\WhatsappButtonSubType;

$whatsapp->message()
    // ...
    ->addButton(WhatsappButtonSubType::QuickReply, 'Yes')
    ->addButton(WhatsappButtonSubType::Url, 'Open link')
    ->send();
```

### Enums

- **`WhatsappTemplateLanguage`**: `EnUs` (`en_US`), `Ar` (`AR`)
- **`WhatsappMediaType`**: `Image`, `Document`
- **`WhatsappButtonSubType`**: `Url`, `QuickReply`, `CopyCode`

Exact template names, languages, and parameter shapes must match what Bevatel approved for your WhatsApp Business account.

## Response

`send()` returns `Illuminate\Http\Client\Response` from Laravel’s HTTP client, so you can use `successful()`, `json()`, `body()`, status codes, etc.

## License

MIT. See the package `composer.json` if a separate license file is added later.
