<?php

declare(strict_types=1);

use LionsMantle\Postmark\AccountConnector;
use LionsMantle\Postmark\Requests\SenderSignatures\CreateSenderSignatureRequest;
use LionsMantle\Postmark\Requests\SenderSignatures\DeleteSenderSignatureRequest;
use LionsMantle\Postmark\Requests\SenderSignatures\GetSenderSignatureRequest;
use LionsMantle\Postmark\Requests\SenderSignatures\GetSenderSignaturesRequest;
use LionsMantle\Postmark\Requests\SenderSignatures\RequestSenderSignatureDkimRequest;
use LionsMantle\Postmark\Requests\SenderSignatures\ResendSenderSignatureConfirmationRequest;
use LionsMantle\Postmark\Requests\SenderSignatures\UpdateSenderSignatureRequest;
use LionsMantle\Postmark\Requests\SenderSignatures\VerifySenderSignatureSpfRequest;
use LionsMantle\Postmark\ServerConnector;

it('sends the documented method, path, query and body', function (Closure $make, string $connector, string $method, string $url, string $body) {
    $sent = sendMocked(new $connector('token'), $make());

    expect($sent->getMethod())->toBe($method)
        ->and((string) $sent->getUri())->toBe('https://api.postmarkapp.com' . $url)
        ->and((string) $sent->getBody())->toBe($body);
})->with([
    'GetSenderSignaturesRequest' => [fn () => new GetSenderSignaturesRequest(['count' => 10, 'offset' => 0]), AccountConnector::class, 'GET', '/senders?count=10&offset=0', ''],
    'GetSenderSignatureRequest' => [fn () => new GetSenderSignatureRequest(123), AccountConnector::class, 'GET', '/senders/123', ''],
    'CreateSenderSignatureRequest' => [fn () => new CreateSenderSignatureRequest(['Key' => 'value']), AccountConnector::class, 'POST', '/senders', '{"Key":"value"}'],
    'UpdateSenderSignatureRequest' => [fn () => new UpdateSenderSignatureRequest(123, ['Key' => 'value']), AccountConnector::class, 'PUT', '/senders/123', '{"Key":"value"}'],
    'DeleteSenderSignatureRequest' => [fn () => new DeleteSenderSignatureRequest(123), AccountConnector::class, 'DELETE', '/senders/123', ''],
    'ResendSenderSignatureConfirmationRequest' => [fn () => new ResendSenderSignatureConfirmationRequest(123), AccountConnector::class, 'POST', '/senders/123/resend', ''],
    'VerifySenderSignatureSpfRequest' => [fn () => new VerifySenderSignatureSpfRequest(123), AccountConnector::class, 'POST', '/senders/123/verifyspf', ''],
    'RequestSenderSignatureDkimRequest' => [fn () => new RequestSenderSignatureDkimRequest(123), AccountConnector::class, 'POST', '/senders/123/requestnewdkim', ''],
]);
