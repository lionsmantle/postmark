<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\Messages;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get outbound message details.
 *
 * GET /messages/outbound/{messageId}/details (send with {@see \LionsMantle\Postmark\ServerConnector}).
 *
 * @see https://postmarkapp.com/developer/api/messages-api
 */
class GetOutboundMessageDetailsRequest extends Request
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
        return sprintf('/messages/outbound/%s/details', rawurlencode((string) $this->messageId));
    }
}
