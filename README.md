<h1 align="center">Postmark for PHP</h1>

<p align="center">
  <a href="https://packagist.org/packages/lionsmantle/postmark"><img src="https://img.shields.io/packagist/v/lionsmantle/postmark?style=flat-square" alt="Latest version"></a>
  <a href="https://packagist.org/packages/lionsmantle/postmark"><img src="https://img.shields.io/packagist/dependency-v/lionsmantle/postmark/php?style=flat-square&logo=php&logoColor=white" alt="PHP version"></a>
  <a href="https://packagist.org/packages/lionsmantle/postmark"><img src="https://img.shields.io/packagist/dt/lionsmantle/postmark?style=flat-square" alt="Total downloads"></a>
  <a href="LICENSE"><img src="https://img.shields.io/packagist/l/lionsmantle/postmark?style=flat-square" alt="License"></a>
</p>

<p align="center"><strong>A <a href="https://docs.saloon.dev">Saloon</a>-based PHP client for the <a href="https://postmarkapp.com/developer">Postmark</a> email API.</strong></p>

---

## Features

- **Full API coverage** — all 87 documented Postmark endpoints, one request class each
- **Both token types** — `ServerConnector` for server tokens, `AccountConnector` for account tokens
- **Postmark field names** — bodies and querystrings are plain arrays that match the Postmark docs exactly
- **Built-in rate limiting** — client-side throttling plus short, sensible backoff on HTTP 429
- **Typed exceptions** — every 4xx/5xx throws a Saloon `RequestException` subclass
- **Everything Saloon offers** — mocking, middleware, retries and plugins work out of the box

## Requirements

- PHP 8.2 or newer
- A Postmark server token, and an account token for account-level endpoints

## Installation

```bash
composer require lionsmantle/postmark
```

## Basic Usage

```php
use LionsMantle\Postmark\ServerConnector;
use LionsMantle\Postmark\Requests\Email\SendEmailRequest;

$postmark = new ServerConnector('YOUR_SERVER_TOKEN');

$response = $postmark->send(new SendEmailRequest([
    'From' => 'sender@example.com',
    'To' => 'receiver@example.com',
    'Subject' => 'Hello from Postmark',
    'TextBody' => 'Hi there',
    'MessageStream' => 'outbound',
]));

echo $response->json('MessageID');
```

> [!TIP]
> Pass `POSTMARK_API_TEST` as the server token to validate requests without delivering any mail.

## Connectors

Postmark issues two kinds of API token. Each endpoint needs one or the other, and every request class names its connector in its docblock.

| Connector | Header | Use for |
|-----------|--------|---------|
| `ServerConnector` | `X-Postmark-Server-Token` | Sending, bounces, templates, messages, stats, message streams, suppressions, webhooks, inbound rules |
| `AccountConnector` | `X-Postmark-Account-Token` | Servers, domains, sender signatures, template push, data removals |

## Requests

Request classes live in `LionsMantle\Postmark\Requests\{Module}`. List endpoints take an optional querystring array, write endpoints take a body array, and IDs go in the constructor.

| Module | Requests | Examples |
|--------|---------:|----------|
| `Email` | 7 | `SendEmailRequest`, `SendBatchEmailsRequest`, `SendEmailWithTemplateRequest`, `SendBulkEmailRequest` |
| `Bounces` | 5 | `GetBouncesRequest`, `GetBounceDumpRequest`, `ActivateBounceRequest` |
| `Templates` | 7 | `GetTemplatesRequest`, `CreateTemplateRequest`, `ValidateTemplateRequest`, `PushTemplatesRequest` |
| `Messages` | 11 | `GetOutboundMessagesRequest`, `GetMessageOpensRequest`, `RetryInboundMessageRequest` |
| `Stats` | 12 | `GetOutboundOverviewRequest`, `GetSentCountsRequest`, `GetClickCountsRequest` |
| `MessageStreams` | 6 | `GetMessageStreamsRequest`, `CreateMessageStreamRequest`, `ArchiveMessageStreamRequest` |
| `Suppressions` | 3 | `GetSuppressionsRequest`, `CreateSuppressionsRequest`, `DeleteSuppressionsRequest` |
| `Webhooks` | 7 | `GetWebhooksRequest`, `CreateWebhookRequest`, `VerifyWebhookRequest` |
| `InboundRules` | 3 | `GetInboundRuleTriggersRequest`, `CreateInboundRuleTriggerRequest` |
| `Servers` | 7 | `GetCurrentServerRequest`, `GetServersRequest`, `CreateServerRequest` |
| `Domains` | 9 | `GetDomainsRequest`, `CreateDomainRequest`, `VerifyDomainDkimRequest` |
| `SenderSignatures` | 8 | `GetSenderSignaturesRequest`, `CreateSenderSignatureRequest` |
| `DataRemovals` | 2 | `CreateDataRemovalRequest`, `GetDataRemovalRequest` |

## Advanced Usage

### Querying and paging

```php
use LionsMantle\Postmark\Requests\Bounces\GetBouncesRequest;

$bounces = $postmark->send(new GetBouncesRequest([
    'count' => 50,
    'offset' => 0,
    'type' => 'HardBounce',
]))->json('Bounces');
```

### Account-level endpoints

```php
use LionsMantle\Postmark\AccountConnector;
use LionsMantle\Postmark\Requests\Servers\GetServersRequest;

$account = new AccountConnector('YOUR_ACCOUNT_TOKEN');

$servers = $account->send(new GetServersRequest(['count' => 100, 'offset' => 0]))->json('Servers');
```

### Handling errors

Postmark returns its own error code in the body of a 422. Read it from the exception's response.

```php
use Saloon\Exceptions\Request\RequestException;

try {
    $postmark->send(new SendEmailRequest($email));
} catch (RequestException $e) {
    $code = $e->getResponse()->json('ErrorCode');    // e.g. 406 (inactive recipient)
    $message = $e->getResponse()->json('Message');
}
```

### Rate limiting

Requests are capped client-side at 10 per second. Requests over the cap wait instead of failing. When Postmark answers with HTTP 429, the connector throws `Saloon\RateLimitPlugin\Exceptions\RateLimitReachedException` and blocks further requests for the `Retry-After` period, or 5 seconds when that header is absent.

Postmark does not publish a fixed limit, so tune it by overriding `resolveLimits()`:

```php
use LionsMantle\Postmark\ServerConnector;
use Saloon\RateLimitPlugin\Limit;

class FastServerConnector extends ServerConnector
{
    protected function resolveLimits(): array
    {
        return [Limit::allow(50)->everySeconds(1)->sleep()];
    }
}
```

### Testing your code

Saloon's `MockClient` works with both connectors, so your tests never touch the network.

```php
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

$postmark->withMockClient(new MockClient([
    SendEmailRequest::class => MockResponse::make(['ErrorCode' => 0, 'MessageID' => 'abc-123']),
]));
```

## Development

```bash
git clone https://github.com/lionsmantle/postmark.git
cd postmark
composer install
composer test
```

Demo scripts in `bin/` read tokens from `config/config.php`. Copy `config/config.php.sample.php` to get started.

```bash
php -f bin/send-email.php -- sender@example.com receiver@example.com "Subject" "Body"
php -f bin/list-bounces.php -- 20
php -f bin/list-servers.php
```

## License

[MIT](LICENSE)
