<?php

declare(strict_types=1);

use LionsMantle\Postmark\AccountConnector;
use LionsMantle\Postmark\Requests\Suppressions\CreateSuppressionsRequest;
use LionsMantle\Postmark\Requests\Suppressions\DeleteSuppressionsRequest;
use LionsMantle\Postmark\Requests\Suppressions\GetSuppressionsRequest;
use LionsMantle\Postmark\ServerConnector;

it('sends the documented method, path, query and body', function (Closure $make, string $connector, string $method, string $url, string $body) {
    $sent = sendMocked(new $connector('token'), $make());

    expect($sent->getMethod())->toBe($method)
        ->and((string) $sent->getUri())->toBe('https://api.postmarkapp.com' . $url)
        ->and((string) $sent->getBody())->toBe($body);
})->with([
    'GetSuppressionsRequest' => [fn () => new GetSuppressionsRequest('id/1', ['count' => 10, 'offset' => 0]), ServerConnector::class, 'GET', '/message-streams/id%2F1/suppressions/dump?count=10&offset=0', ''],
    'CreateSuppressionsRequest' => [fn () => new CreateSuppressionsRequest('id/1', ['Key' => 'value']), ServerConnector::class, 'POST', '/message-streams/id%2F1/suppressions', '{"Key":"value"}'],
    'DeleteSuppressionsRequest' => [fn () => new DeleteSuppressionsRequest('id/1', ['Key' => 'value']), ServerConnector::class, 'POST', '/message-streams/id%2F1/suppressions/delete', '{"Key":"value"}'],
]);
