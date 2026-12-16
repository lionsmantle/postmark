<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\Messages;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Bypass rules for a blocked inbound message.
 *
 * PUT /messages/inbound/{messageId}/bypass (send with {@see \LionsMantle\Postmark\ServerConnector}).
 *
 * @see https://postmarkapp.com/developer/api/messages-api
 */
class BypassInboundMessageRulesRequest extends Request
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
        return sprintf('/messages/inbound/%s/bypass', rawurlencode((string) $this->messageId));
    }
}
