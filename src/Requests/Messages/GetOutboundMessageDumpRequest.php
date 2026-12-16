<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\Messages;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get the raw source of an outbound message.
 *
 * GET /messages/outbound/{messageId}/dump (send with {@see \LionsMantle\Postmark\ServerConnector}).
 *
 * @see https://postmarkapp.com/developer/api/messages-api
 */
class GetOutboundMessageDumpRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param string $messageId Message Id.
     */
    public function __construct(
        protected readonly string $messageId,
    ) {
    }

    /**
     * Resolve the endpoint path.
     */
    public function resolveEndpoint(): string
    {
        return sprintf('/messages/outbound/%s/dump', rawurlencode((string) $this->messageId));
    }
}
