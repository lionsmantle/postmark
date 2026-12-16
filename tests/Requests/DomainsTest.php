<?php

declare(strict_types=1);

use LionsMantle\Postmark\AccountConnector;
use LionsMantle\Postmark\Requests\Domains\CreateDomainRequest;
use LionsMantle\Postmark\Requests\Domains\DeleteDomainRequest;
use LionsMantle\Postmark\Requests\Domains\GetDomainRequest;
use LionsMantle\Postmark\Requests\Domains\GetDomainsRequest;
use LionsMantle\Postmark\Requests\Domains\RotateDomainDkimRequest;
use LionsMantle\Postmark\Requests\Domains\UpdateDomainRequest;
use LionsMantle\Postmark\Requests\Domains\VerifyDomainDkimRequest;
use LionsMantle\Postmark\Requests\Domains\VerifyDomainReturnPathRequest;
use LionsMantle\Postmark\Requests\Domains\VerifyDomainSpfRequest;
use LionsMantle\Postmark\ServerConnector;

it('sends the documented method, path, query and body', function (Closure $make, string $connector, string $method, string $url, string $body) {
    $sent = sendMocked(new $connector('token'), $make());

    expect($sent->getMethod())->toBe($method)
        ->and((string) $sent->getUri())->toBe('https://api.postmarkapp.com' . $url)
        ->and((string) $sent->getBody())->toBe($body);
})->with([
    'GetDomainsRequest' => [fn () => new GetDomainsRequest(['count' => 10, 'offset' => 0]), AccountConnector::class, 'GET', '/domains?count=10&offset=0', ''],
    'GetDomainRequest' => [fn () => new GetDomainRequest(123), AccountConnector::class, 'GET', '/domains/123', ''],
    'CreateDomainRequest' => [fn () => new CreateDomainRequest(['Key' => 'value']), AccountConnector::class, 'POST', '/domains', '{"Key":"value"}'],
    'UpdateDomainRequest' => [fn () => new UpdateDomainRequest(123, ['Key' => 'value']), AccountConnector::class, 'PUT', '/domains/123', '{"Key":"value"}'],
    'DeleteDomainRequest' => [fn () => new DeleteDomainRequest(123), AccountConnector::class, 'DELETE', '/domains/123', ''],
    'VerifyDomainDkimRequest' => [fn () => new VerifyDomainDkimRequest(123), AccountConnector::class, 'PUT', '/domains/123/verifyDkim', ''],
    'VerifyDomainReturnPathRequest' => [fn () => new VerifyDomainReturnPathRequest(123), AccountConnector::class, 'PUT', '/domains/123/verifyReturnPath', ''],
    'VerifyDomainSpfRequest' => [fn () => new VerifyDomainSpfRequest(123), AccountConnector::class, 'POST', '/domains/123/verifyspf', ''],
    'RotateDomainDkimRequest' => [fn () => new RotateDomainDkimRequest(123), AccountConnector::class, 'POST', '/domains/123/rotatedkim', ''],
]);
