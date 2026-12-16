# lionsmantle/postmark

Saloon-based client for the [Postmark API](https://postmarkapp.com/developer). Covers all 87 documented endpoints.

## Usage

Postmark has two token types, so there are two connectors:

- `ServerConnector` — server token: sending, bounces, templates, messages, stats, streams, suppressions, webhooks, inbound rules.
- `AccountConnector` — account token: servers, domains, sender signatures, template push, data removals.

Each endpoint is one request class under `LionsMantle\Postmark\Requests\{Module}`. Bodies and querystrings use Postmark's own field names.

```php
use LionsMantle\Postmark\ServerConnector;
use LionsMantle\Postmark\Requests\Email\SendEmailRequest;
use LionsMantle\Postmark\Requests\Bounces\GetBouncesRequest;

$postmark = new ServerConnector($serverToken); // 'POSTMARK_API_TEST' validates without delivering

$postmark->send(new SendEmailRequest([
    'From' => 'sender@example.com',
    'To' => 'receiver@example.com',
    'Subject' => 'Hello',
    'TextBody' => 'Hi there',
    'MessageStream' => 'outbound',
]))->json('MessageID');

$bounces = $postmark->send(new GetBouncesRequest(['count' => 50, 'offset' => 0]))->json('Bounces');
```

Errors throw Saloon `RequestException` subclasses; read Postmark's code with `$e->getResponse()->json('ErrorCode')`.

Rate limiting: requests are capped client-side at 10/second (excess requests wait). A 429 throws `RateLimitReachedException` and blocks further requests for `Retry-After` seconds, or 5 seconds if absent. Override `resolveLimits()` in a subclass to tune.

## Demo scripts

Copy `config/config.php.sample.php` to `config/config.php` and fill in tokens.

```sh
php -f bin/send-email.php -- sender@example.com receiver@example.com "Subject" "Body"
php -f bin/list-bounces.php -- 20
php -f bin/list-servers.php
```

## Tests

```sh
vendor/bin/pest
```
