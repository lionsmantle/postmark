<?php

declare(strict_types=1);

use LionsMantle\Postmark\AccountConnector;
use LionsMantle\Postmark\Requests\InboundRules\CreateInboundRuleTriggerRequest;
use LionsMantle\Postmark\Requests\InboundRules\DeleteInboundRuleTriggerRequest;
use LionsMantle\Postmark\Requests\InboundRules\GetInboundRuleTriggersRequest;
use LionsMantle\Postmark\ServerConnector;

it('sends the documented method, path, query and body', function (Closure $make, string $connector, string $method, string $url, string $body) {
    $sent = sendMocked(new $connector('token'), $make());

    expect($sent->getMethod())->toBe($method)
        ->and((string) $sent->getUri())->toBe('https://api.postmarkapp.com' . $url)
        ->and((string) $sent->getBody())->toBe($body);
})->with([
    'GetInboundRuleTriggersRequest' => [fn () => new GetInboundRuleTriggersRequest(['count' => 10, 'offset' => 0]), ServerConnector::class, 'GET', '/triggers/inboundrules?count=10&offset=0', ''],
    'CreateInboundRuleTriggerRequest' => [fn () => new CreateInboundRuleTriggerRequest(['Key' => 'value']), ServerConnector::class, 'POST', '/triggers/inboundrules', '{"Key":"value"}'],
    'DeleteInboundRuleTriggerRequest' => [fn () => new DeleteInboundRuleTriggerRequest(123), ServerConnector::class, 'DELETE', '/triggers/inboundrules/123', ''],
]);
