<?php

declare(strict_types=1);

use LionsMantle\Postmark\AccountConnector;
use LionsMantle\Postmark\Requests\Servers\GetServersRequest;

it('authenticates with the account token header', function () {
    $sent = sendMocked(new AccountConnector('account-token'), new GetServersRequest(['count' => 1, 'offset' => 0]));

    expect($sent->getHeaderLine('X-Postmark-Account-Token'))->toBe('account-token')
        ->and($sent->hasHeader('X-Postmark-Server-Token'))->toBeFalse();
});
