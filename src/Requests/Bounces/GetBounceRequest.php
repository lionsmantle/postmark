<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\Bounces;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get a single bounce.
 *
 * GET /bounces/{bounceId} (send with {@see \LionsMantle\Postmark\ServerConnector}).
 *
 * @see https://postmarkapp.com/developer/api/bounce-api
 */
class GetBounceRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param int $bounceId Bounce Id.
     */
    public function __construct(
        protected readonly int $bounceId,
    ) {
    }

    /**
     * Resolve the endpoint path.
     */
    public function resolveEndpoint(): string
    {
        return sprintf('/bounces/%s', rawurlencode((string) $this->bounceId));
    }
}
