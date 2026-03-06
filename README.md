# YEB InvoicingAPI

PHP SDK for the YEB Invoicing API. Generate invoices, proformas, receipts, credit and debit notes.

Works standalone (plain PHP) or with Laravel (Facade + auto-discovery).

## Requirements

- PHP 8.1+
- cURL extension
- [YEB API Key](https://yeb.to) (free tier available)

## Installation

```bash
composer require yebto/invoicing-api
```

## Standalone Usage

```php
use Yebto\InvoicingAPI\InvoicingAPI;

$api = new InvoicingAPI(['key' => 'your-api-key']);
$result = $api->proforma();
```

## Laravel Usage

Add your API key to `.env`:

```
YEB_KEY_ID=your-api-key
```

Use via Facade:

```php
use InvoicingAPI;

$result = InvoicingAPI::proforma();
```

Or via dependency injection:

```php
use Yebto\InvoicingAPI\InvoicingAPI;

public function handle(InvoicingAPI $api)
{
    $result = $api->proforma();
}
```

### Publish Config

```bash
php artisan vendor:publish --tag=yebto-invoicing-config
```

## Available Methods

| Method | Description |
|--------|-------------|
| `proforma()` | Generate a proforma invoice |
| `invoice()` | Generate an invoice |
| `debitNote()` | Generate a debit note |
| `creditNote()` | Generate a credit note |
| `receipt()` | Generate a receipt |


All methods accept an optional `$extra` array parameter for additional API options.

## Error Handling

```php
use Yebto\ApiClient\Exceptions\ApiException;
use Yebto\ApiClient\Exceptions\AuthenticationException;
use Yebto\ApiClient\Exceptions\RateLimitException;

try {
    $result = $api->proforma();
} catch (AuthenticationException $e) {
    // Missing or invalid API key (401)
} catch (RateLimitException $e) {
    // Too many requests (429)
} catch (ApiException $e) {
    echo $e->getMessage();
    echo $e->getHttpCode();
}
```

## Free API Access

Register at [yeb.to](https://yeb.to) with Google OAuth to get a free API key.

## Support

- API Documentation: [https://yeb.to/api/invoicing](https://yeb.to/api/invoicing)
- Email: support@yeb.to
- Issues: [GitHub Issues](https://github.com/yebto/invoicing-api/issues)

## License

MIT - NETOX Ltd.
