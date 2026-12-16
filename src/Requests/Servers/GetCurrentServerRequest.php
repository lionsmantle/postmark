<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\Servers;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get the server the server token belongs to.
 *
 * GET /server (send with {@see \LionsMantle\Postmark\ServerConnector}).
 *
 * @see https://postmarkapp.com/developer/api/server-api
 */
class GetCurrentServerRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * Resolve the endpoint path.
     */
    public function resolveEndpoint(): string
    {
        return '/server';
    }
}
