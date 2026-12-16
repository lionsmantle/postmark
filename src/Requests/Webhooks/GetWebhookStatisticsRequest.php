<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\Webhooks;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get delivery statistics for a webhook.
 *
 * GET /webhooks/{webhookId}/statistics (send with {@see \LionsMantle\Postmark\ServerConnector}).
 *
 * @see https://postmarkapp.com/developer/api/webhooks-api
 */
class GetWebhookStatisticsRequest extends Request
{
    protected Method $method = Method::GET;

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
        return sprintf('/webhooks/%s/statistics', rawurlencode((string) $this->webhookId));
    }
}
