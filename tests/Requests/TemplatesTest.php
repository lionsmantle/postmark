<?php

declare(strict_types=1);

use LionsMantle\Postmark\AccountConnector;
use LionsMantle\Postmark\Requests\Templates\CreateTemplateRequest;
use LionsMantle\Postmark\Requests\Templates\DeleteTemplateRequest;
use LionsMantle\Postmark\Requests\Templates\GetTemplateRequest;
use LionsMantle\Postmark\Requests\Templates\GetTemplatesRequest;
use LionsMantle\Postmark\Requests\Templates\PushTemplatesRequest;
use LionsMantle\Postmark\Requests\Templates\UpdateTemplateRequest;
use LionsMantle\Postmark\Requests\Templates\ValidateTemplateRequest;
use LionsMantle\Postmark\ServerConnector;

it('sends the documented method, path, query and body', function (Closure $make, string $connector, string $method, string $url, string $body) {
    $sent = sendMocked(new $connector('token'), $make());

    expect($sent->getMethod())->toBe($method)
        ->and((string) $sent->getUri())->toBe('https://api.postmarkapp.com' . $url)
        ->and((string) $sent->getBody())->toBe($body);
})->with([
    'PushTemplatesRequest' => [fn () => new PushTemplatesRequest(['Key' => 'value']), AccountConnector::class, 'PUT', '/templates/push', '{"Key":"value"}'],
    'GetTemplateRequest' => [fn () => new GetTemplateRequest('my-alias'), ServerConnector::class, 'GET', '/templates/my-alias', ''],
    'CreateTemplateRequest' => [fn () => new CreateTemplateRequest(['Key' => 'value']), ServerConnector::class, 'POST', '/templates', '{"Key":"value"}'],
    'UpdateTemplateRequest' => [fn () => new UpdateTemplateRequest('my-alias', ['Key' => 'value']), ServerConnector::class, 'PUT', '/templates/my-alias', '{"Key":"value"}'],
    'GetTemplatesRequest' => [fn () => new GetTemplatesRequest(['count' => 10, 'offset' => 0]), ServerConnector::class, 'GET', '/templates?count=10&offset=0', ''],
    'DeleteTemplateRequest' => [fn () => new DeleteTemplateRequest('my-alias'), ServerConnector::class, 'DELETE', '/templates/my-alias', ''],
    'ValidateTemplateRequest' => [fn () => new ValidateTemplateRequest(['Key' => 'value']), ServerConnector::class, 'POST', '/templates/validate', '{"Key":"value"}'],
]);
