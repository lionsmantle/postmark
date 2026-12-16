<?php

declare(strict_types=1);

use LionsMantle\Postmark\AccountConnector;
use LionsMantle\Postmark\Requests\Webhooks\CreateWebhookRequest;
use LionsMantle\Postmark\Requests\Webhooks\DeleteWebhookRequest;
use LionsMantle\Postmark\Requests\Webhooks\GetWebhookRequest;
use LionsMantle\Postmark\Requests\Webhooks\GetWebhookStatisticsRequest;
use LionsMantle\Postmark\Requests\Webhooks\GetWebhooksRequest;
use LionsMantle\Postmark\Requests\Webhooks\UpdateWebhookRequest;
use LionsMantle\Postmark\Requests\Webhooks\VerifyWebhookRequest;
use LionsMantle\Postmark\ServerConnector;

it('sends the documented method, path, query and body', function (Closure $make, string $connector, string $method, string $url, string $body) {
    $sent = sendMocked(new $connector('token'), $make());

    expect($sent->getMethod())->toBe($method)
        ->and((string) $sent->getUri())->toBe('https://api.postmarkapp.com' . $url)
        ->and((string) $sent->getBody())->toBe($body);
})->with([
    'GetWebhooksRequest' => [fn () => new GetWebhooksRequest(['count' => 10, 'offset' => 0]), ServerConnector::class, 'GET', '/webhooks?count=10&offset=0', ''],
    'GetWebhookRequest' => [fn () => new GetWebhookRequest(123), ServerConnector::class, 'GET', '/webhooks/123', ''],
    'CreateWebhookRequest' => [fn () => new CreateWebhookRequest(['Key' => 'value']), ServerConnector::class, 'POST', '/webhooks', '{"Key":"value"}'],
    'UpdateWebhookRequest' => [fn () => new UpdateWebhookRequest(123, ['Key' => 'value']), ServerConnector::class, 'PUT', '/webhooks/123', '{"Key":"value"}'],
    'VerifyWebhookRequest' => [fn () => new VerifyWebhookRequest(123), ServerConnector::class, 'POST', '/webhooks/123/verify', ''],
    'DeleteWebhookRequest' => [fn () => new DeleteWebhookRequest(123), ServerConnector::class, 'DELETE', '/webhooks/123', ''],
    'GetWebhookStatisticsRequest' => [fn () => new GetWebhookStatisticsRequest(123), ServerConnector::class, 'GET', '/webhooks/123/statistics', ''],
]);
