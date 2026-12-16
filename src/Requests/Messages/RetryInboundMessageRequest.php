<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\Messages;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Retry a failed inbound message.
 *
 * PUT /messages/inbound/{messageId}/retry (send with {@see \LionsMantle\Postmark\ServerConnector}).
 *
 * @see https://postmarkapp.com/developer/api/messages-api
 */
class RetryInboundMessageRequest extends Request
{
    protected Method $method = Method::PUT;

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
        return sprintf('/messages/inbound/%s/retry', rawurlencode((string) $this->messageId));
    }
}
