<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\Bounces;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get delivery stats: inactive mail count and bounce counts by type.
 *
 * GET /deliverystats (send with {@see \LionsMantle\Postmark\ServerConnector}).
 *
 * @see https://postmarkapp.com/developer/api/bounce-api
 */
class GetDeliveryStatsRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * Resolve the endpoint path.
     */
    public function resolveEndpoint(): string
    {
        return '/deliverystats';
    }
}
