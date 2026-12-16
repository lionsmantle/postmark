<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\Webhooks;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Test a webhook endpoint for each enabled event type.
 *
 * POST /webhooks/{webhookId}/verify (send with {@see \LionsMantle\Postmark\ServerConnector}).
 *
 * @see https://postmarkapp.com/developer/api/webhooks-api
 */
class VerifyWebhookRequest extends Request
{
    protected Method $method = Method::POST;

    /**
     * @param int $webhookId Webhook Id.
     */
    public function __construct(
        protected readonly int $webhookId,
    ) {
    }

    /**
     * Resolve the endpoint path.
     */
    public function resolveEndpoint(): string
    {
        return sprintf('/webhooks/%s/verify', rawurlencode((string) $this->webhookId));
    }
}
