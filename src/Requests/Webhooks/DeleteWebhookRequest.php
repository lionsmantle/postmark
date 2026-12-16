<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\Webhooks;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete a webhook.
 *
 * DELETE /webhooks/{webhookId} (send with {@see \LionsMantle\Postmark\ServerConnector}).
 *
 * @see https://postmarkapp.com/developer/api/webhooks-api
 */
class DeleteWebhookRequest extends Request
{
    protected Method $method = Method::DELETE;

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
        return sprintf('/webhooks/%s', rawurlencode((string) $this->webhookId));
    }
}
