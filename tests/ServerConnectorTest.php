<?php

declare(strict_types=1);

use LionsMantle\Postmark\Requests\Servers\GetCurrentServerRequest;
use LionsMantle\Postmark\ServerConnector;

it('authenticates with the server token header and sends JSON headers', function () {
    $sent = sendMocked(new ServerConnector('server-token'), new GetCurrentServerRequest());

    expect($sent->getHeaderLine('X-Postmark-Server-Token'))->toBe('server-token')
        ->and($sent->hasHeader('X-Postmark-Account-Token'))->toBeFalse()
        ->and($sent->getHeaderLine('Accept'))->toBe('application/json')
        ->and($sent->getHeaderLine('Content-Type'))->toBe('application/json');
});
