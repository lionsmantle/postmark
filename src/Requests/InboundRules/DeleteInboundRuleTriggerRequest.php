<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\InboundRules;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete an inbound rule trigger.
 *
 * DELETE /triggers/inboundrules/{triggerId} (send with {@see \LionsMantle\Postmark\ServerConnector}).
 *
 * @see https://postmarkapp.com/developer/api/inbound-rules-triggers-api
 */
class DeleteInboundRuleTriggerRequest extends Request
{
    protected Method $method = Method::DELETE;

    /**
     * @param int $triggerId Trigger Id.
     */
    public function __construct(
        protected readonly int $triggerId,
    ) {
    }

    /**
     * Resolve the endpoint path.
     */
    public function resolveEndpoint(): string
    {
        return sprintf('/triggers/inboundrules/%s', rawurlencode((string) $this->triggerId));
    }
}
