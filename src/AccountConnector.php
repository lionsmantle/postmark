<?php

declare(strict_types=1);

namespace LionsMantle\Postmark;

use Saloon\Contracts\Authenticator;
use Saloon\Http\Auth\HeaderAuthenticator;

/**
 * Connector for account-level endpoints (servers, domains, sender signatures, template push, data removals).
 */
class AccountConnector extends PostmarkConnector
{
    /**
     * @param string $accountToken Account API token from the account's API Tokens tab.
     */
    public function __construct(
        protected readonly string $accountToken,
    ) {
    }

    /**
     * Authenticate with the X-Postmark-Account-Token header.
     */
    protected function defaultAuth(): Authenticator
    {
        return new HeaderAuthenticator($this->accountToken, 'X-Postmark-Account-Token');
    }
}
