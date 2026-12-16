<?php

declare(strict_types=1);

namespace LionsMantle\Postmark;

use Saloon\Contracts\Authenticator;
use Saloon\Http\Auth\HeaderAuthenticator;

/**
 * Connector for server-level endpoints (sending, bounces, templates, messages, stats, ...).
 *
 * Pass "POSTMARK_API_TEST" as the token to validate requests without delivering mail.
 */
class ServerConnector extends PostmarkConnector
{
    /**
     * @param string $serverToken Server API token from the server's API Tokens tab.
     */
    public function __construct(
        protected readonly string $serverToken,
    ) {
    }

    /**
     * Authenticate with the X-Postmark-Server-Token header.
     */
    protected function defaultAuth(): Authenticator
    {
        return new HeaderAuthenticator($this->serverToken, 'X-Postmark-Server-Token');
    }
}
