<?php

declare(strict_types=1);

use LionsMantle\Postmark\AccountConnector;
use LionsMantle\Postmark\Requests\MessageStreams\ArchiveMessageStreamRequest;
use LionsMantle\Postmark\Requests\MessageStreams\CreateMessageStreamRequest;
use LionsMantle\Postmark\Requests\MessageStreams\GetMessageStreamRequest;
use LionsMantle\Postmark\Requests\MessageStreams\GetMessageStreamsRequest;
use LionsMantle\Postmark\Requests\MessageStreams\UnarchiveMessageStreamRequest;
use LionsMantle\Postmark\Requests\MessageStreams\UpdateMessageStreamRequest;
use LionsMantle\Postmark\ServerConnector;

it('sends the documented method, path, query and body', function (Closure $make, string $connector, string $method, string $url, string $body) {
    $sent = sendMocked(new $connector('token'), $make());

    expect($sent->getMethod())->toBe($method)
        ->and((string) $sent->getUri())->toBe('https://api.postmarkapp.com' . $url)
        ->and((string) $sent->getBody())->toBe($body);
})->with([
    'GetMessageStreamsRequest' => [fn () => new GetMessageStreamsRequest(['count' => 10, 'offset' => 0]), ServerConnector::class, 'GET', '/message-streams?count=10&offset=0', ''],
    'GetMessageStreamRequest' => [fn () => new GetMessageStreamRequest('id/1'), ServerConnector::class, 'GET', '/message-streams/id%2F1', ''],
    'UpdateMessageStreamRequest' => [fn () => new UpdateMessageStreamRequest('id/1', ['Key' => 'value']), ServerConnector::class, 'PATCH', '/message-streams/id%2F1', '{"Key":"value"}'],
    'CreateMessageStreamRequest' => [fn () => new CreateMessageStreamRequest(['Key' => 'value']), ServerConnector::class, 'POST', '/message-streams', '{"Key":"value"}'],
    'ArchiveMessageStreamRequest' => [fn () => new ArchiveMessageStreamRequest('id/1'), ServerConnector::class, 'POST', '/message-streams/id%2F1/archive', ''],
    'UnarchiveMessageStreamRequest' => [fn () => new UnarchiveMessageStreamRequest('id/1'), ServerConnector::class, 'POST', '/message-streams/id%2F1/unarchive', ''],
]);
