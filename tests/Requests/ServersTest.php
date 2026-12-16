<?php

declare(strict_types=1);

use LionsMantle\Postmark\AccountConnector;
use LionsMantle\Postmark\Requests\Servers\CreateServerRequest;
use LionsMantle\Postmark\Requests\Servers\DeleteServerRequest;
use LionsMantle\Postmark\Requests\Servers\GetCurrentServerRequest;
use LionsMantle\Postmark\Requests\Servers\GetServerRequest;
use LionsMantle\Postmark\Requests\Servers\GetServersRequest;
use LionsMantle\Postmark\Requests\Servers\UpdateCurrentServerRequest;
use LionsMantle\Postmark\Requests\Servers\UpdateServerRequest;
use LionsMantle\Postmark\ServerConnector;

it('sends the documented method, path, query and body', function (Closure $make, string $connector, string $method, string $url, string $body) {
    $sent = sendMocked(new $connector('token'), $make());

    expect($sent->getMethod())->toBe($method)
        ->and((string) $sent->getUri())->toBe('https://api.postmarkapp.com' . $url)
        ->and((string) $sent->getBody())->toBe($body);
})->with([
    'GetCurrentServerRequest' => [fn () => new GetCurrentServerRequest(), ServerConnector::class, 'GET', '/server', ''],
    'UpdateCurrentServerRequest' => [fn () => new UpdateCurrentServerRequest(['Key' => 'value']), ServerConnector::class, 'PUT', '/server', '{"Key":"value"}'],
    'GetServerRequest' => [fn () => new GetServerRequest(123), AccountConnector::class, 'GET', '/servers/123', ''],
    'CreateServerRequest' => [fn () => new CreateServerRequest(['Key' => 'value']), AccountConnector::class, 'POST', '/servers', '{"Key":"value"}'],
    'UpdateServerRequest' => [fn () => new UpdateServerRequest(123, ['Key' => 'value']), AccountConnector::class, 'PUT', '/servers/123', '{"Key":"value"}'],
    'GetServersRequest' => [fn () => new GetServersRequest(['count' => 10, 'offset' => 0]), AccountConnector::class, 'GET', '/servers?count=10&offset=0', ''],
    'DeleteServerRequest' => [fn () => new DeleteServerRequest(123), AccountConnector::class, 'DELETE', '/servers/123', ''],
]);
