<?php

declare(strict_types=1);

use LionsMantle\Postmark\AccountConnector;
use LionsMantle\Postmark\Requests\Messages\BypassInboundMessageRulesRequest;
use LionsMantle\Postmark\Requests\Messages\GetInboundMessageDetailsRequest;
use LionsMantle\Postmark\Requests\Messages\GetInboundMessagesRequest;
use LionsMantle\Postmark\Requests\Messages\GetMessageClicksForMessageRequest;
use LionsMantle\Postmark\Requests\Messages\GetMessageClicksRequest;
use LionsMantle\Postmark\Requests\Messages\GetMessageOpensForMessageRequest;
use LionsMantle\Postmark\Requests\Messages\GetMessageOpensRequest;
use LionsMantle\Postmark\Requests\Messages\GetOutboundMessageDetailsRequest;
use LionsMantle\Postmark\Requests\Messages\GetOutboundMessageDumpRequest;
use LionsMantle\Postmark\Requests\Messages\GetOutboundMessagesRequest;
use LionsMantle\Postmark\Requests\Messages\RetryInboundMessageRequest;
use LionsMantle\Postmark\ServerConnector;

it('sends the documented method, path, query and body', function (Closure $make, string $connector, string $method, string $url, string $body) {
    $sent = sendMocked(new $connector('token'), $make());

    expect($sent->getMethod())->toBe($method)
        ->and((string) $sent->getUri())->toBe('https://api.postmarkapp.com' . $url)
        ->and((string) $sent->getBody())->toBe($body);
})->with([
    'GetOutboundMessagesRequest' => [fn () => new GetOutboundMessagesRequest(['count' => 10, 'offset' => 0]), ServerConnector::class, 'GET', '/messages/outbound?count=10&offset=0', ''],
    'GetOutboundMessageDetailsRequest' => [fn () => new GetOutboundMessageDetailsRequest('id/1'), ServerConnector::class, 'GET', '/messages/outbound/id%2F1/details', ''],
    'GetOutboundMessageDumpRequest' => [fn () => new GetOutboundMessageDumpRequest('id/1'), ServerConnector::class, 'GET', '/messages/outbound/id%2F1/dump', ''],
    'GetInboundMessagesRequest' => [fn () => new GetInboundMessagesRequest(['count' => 10, 'offset' => 0]), ServerConnector::class, 'GET', '/messages/inbound?count=10&offset=0', ''],
    'GetInboundMessageDetailsRequest' => [fn () => new GetInboundMessageDetailsRequest('id/1'), ServerConnector::class, 'GET', '/messages/inbound/id%2F1/details', ''],
    'BypassInboundMessageRulesRequest' => [fn () => new BypassInboundMessageRulesRequest('id/1'), ServerConnector::class, 'PUT', '/messages/inbound/id%2F1/bypass', ''],
    'RetryInboundMessageRequest' => [fn () => new RetryInboundMessageRequest('id/1'), ServerConnector::class, 'PUT', '/messages/inbound/id%2F1/retry', ''],
    'GetMessageOpensRequest' => [fn () => new GetMessageOpensRequest(['count' => 10, 'offset' => 0]), ServerConnector::class, 'GET', '/messages/outbound/opens?count=10&offset=0', ''],
    'GetMessageOpensForMessageRequest' => [fn () => new GetMessageOpensForMessageRequest('id/1', ['count' => 10, 'offset' => 0]), ServerConnector::class, 'GET', '/messages/outbound/opens/id%2F1?count=10&offset=0', ''],
    'GetMessageClicksRequest' => [fn () => new GetMessageClicksRequest(['count' => 10, 'offset' => 0]), ServerConnector::class, 'GET', '/messages/outbound/clicks?count=10&offset=0', ''],
    'GetMessageClicksForMessageRequest' => [fn () => new GetMessageClicksForMessageRequest('id/1', ['count' => 10, 'offset' => 0]), ServerConnector::class, 'GET', '/messages/outbound/clicks/id%2F1?count=10&offset=0', ''],
]);
