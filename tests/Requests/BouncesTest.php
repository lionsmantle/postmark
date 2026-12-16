<?php

declare(strict_types=1);

use LionsMantle\Postmark\AccountConnector;
use LionsMantle\Postmark\Requests\Bounces\ActivateBounceRequest;
use LionsMantle\Postmark\Requests\Bounces\GetBounceDumpRequest;
use LionsMantle\Postmark\Requests\Bounces\GetBounceRequest;
use LionsMantle\Postmark\Requests\Bounces\GetBouncesRequest;
use LionsMantle\Postmark\Requests\Bounces\GetDeliveryStatsRequest;
use LionsMantle\Postmark\ServerConnector;

it('sends the documented method, path, query and body', function (Closure $make, string $connector, string $method, string $url, string $body) {
    $sent = sendMocked(new $connector('token'), $make());

    expect($sent->getMethod())->toBe($method)
        ->and((string) $sent->getUri())->toBe('https://api.postmarkapp.com' . $url)
        ->and((string) $sent->getBody())->toBe($body);
})->with([
    'GetDeliveryStatsRequest' => [fn () => new GetDeliveryStatsRequest(), ServerConnector::class, 'GET', '/deliverystats', ''],
    'GetBouncesRequest' => [fn () => new GetBouncesRequest(['count' => 10, 'offset' => 0]), ServerConnector::class, 'GET', '/bounces?count=10&offset=0', ''],
    'GetBounceRequest' => [fn () => new GetBounceRequest(123), ServerConnector::class, 'GET', '/bounces/123', ''],
    'GetBounceDumpRequest' => [fn () => new GetBounceDumpRequest(123), ServerConnector::class, 'GET', '/bounces/123/dump', ''],
    'ActivateBounceRequest' => [fn () => new ActivateBounceRequest(123), ServerConnector::class, 'PUT', '/bounces/123/activate', ''],
]);
