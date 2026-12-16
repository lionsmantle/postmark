<?php

declare(strict_types=1);

use LionsMantle\Postmark\AccountConnector;
use LionsMantle\Postmark\Requests\DataRemovals\CreateDataRemovalRequest;
use LionsMantle\Postmark\Requests\DataRemovals\GetDataRemovalRequest;
use LionsMantle\Postmark\ServerConnector;

it('sends the documented method, path, query and body', function (Closure $make, string $connector, string $method, string $url, string $body) {
    $sent = sendMocked(new $connector('token'), $make());

    expect($sent->getMethod())->toBe($method)
        ->and((string) $sent->getUri())->toBe('https://api.postmarkapp.com' . $url)
        ->and((string) $sent->getBody())->toBe($body);
})->with([
    'CreateDataRemovalRequest' => [fn () => new CreateDataRemovalRequest(['Key' => 'value']), AccountConnector::class, 'POST', '/data-removals', '{"Key":"value"}'],
    'GetDataRemovalRequest' => [fn () => new GetDataRemovalRequest(123), AccountConnector::class, 'GET', '/data-removals/123', ''],
]);
