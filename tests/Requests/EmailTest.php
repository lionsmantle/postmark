<?php

declare(strict_types=1);

use LionsMantle\Postmark\AccountConnector;
use LionsMantle\Postmark\Requests\Email\GetBulkEmailStatusRequest;
use LionsMantle\Postmark\Requests\Email\GetBulkEmailsRequest;
use LionsMantle\Postmark\Requests\Email\SendBatchEmailsRequest;
use LionsMantle\Postmark\Requests\Email\SendBatchWithTemplatesRequest;
use LionsMantle\Postmark\Requests\Email\SendBulkEmailRequest;
use LionsMantle\Postmark\Requests\Email\SendEmailRequest;
use LionsMantle\Postmark\Requests\Email\SendEmailWithTemplateRequest;
use LionsMantle\Postmark\ServerConnector;

it('sends the documented method, path, query and body', function (Closure $make, string $connector, string $method, string $url, string $body) {
    $sent = sendMocked(new $connector('token'), $make());

    expect($sent->getMethod())->toBe($method)
        ->and((string) $sent->getUri())->toBe('https://api.postmarkapp.com' . $url)
        ->and((string) $sent->getBody())->toBe($body);
})->with([
    'SendEmailRequest' => [fn () => new SendEmailRequest(['Key' => 'value']), ServerConnector::class, 'POST', '/email', '{"Key":"value"}'],
    'SendBatchEmailsRequest' => [fn () => new SendBatchEmailsRequest(['Key' => 'value']), ServerConnector::class, 'POST', '/email/batch', '{"Key":"value"}'],
    'SendBulkEmailRequest' => [fn () => new SendBulkEmailRequest(['Key' => 'value']), ServerConnector::class, 'POST', '/email/bulk', '{"Key":"value"}'],
    'GetBulkEmailStatusRequest' => [fn () => new GetBulkEmailStatusRequest('id/1'), ServerConnector::class, 'GET', '/email/bulk/id%2F1', ''],
    'GetBulkEmailsRequest' => [fn () => new GetBulkEmailsRequest(['count' => 10, 'offset' => 0]), ServerConnector::class, 'GET', '/email/bulk?count=10&offset=0', ''],
    'SendEmailWithTemplateRequest' => [fn () => new SendEmailWithTemplateRequest(['Key' => 'value']), ServerConnector::class, 'POST', '/email/withTemplate', '{"Key":"value"}'],
    'SendBatchWithTemplatesRequest' => [fn () => new SendBatchWithTemplatesRequest(['Key' => 'value']), ServerConnector::class, 'POST', '/email/batchWithTemplates', '{"Key":"value"}'],
]);

it('sends a batch as a JSON array', function () {
    $sent = sendMocked(new ServerConnector('token'), new SendBatchEmailsRequest([
        ['To' => 'a@example.com'],
        ['To' => 'b@example.com'],
    ]));

    expect((string) $sent->getBody())->toBe('[{"To":"a@example.com"},{"To":"b@example.com"}]');
});
