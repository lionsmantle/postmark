<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\Servers;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete a server.
 *
 * DELETE /servers/{serverId} (send with {@see \LionsMantle\Postmark\AccountConnector}).
 *
 * @see https://postmarkapp.com/developer/api/servers-api
 */
class DeleteServerRequest extends Request
{
    protected Method $method = Method::DELETE;

    /**
     * @param int $serverId Server Id.
     */
    public function __construct(
        protected readonly int $serverId,
    ) {
    }

    /**
     * Resolve the endpoint path.
     */
    public function resolveEndpoint(): string
    {
        return sprintf('/servers/%s', rawurlencode((string) $this->serverId));
    }
}
