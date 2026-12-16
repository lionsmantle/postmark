<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\Bounces;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get the raw SMTP dump of a bounce.
 *
 * GET /bounces/{bounceId}/dump (send with {@see \LionsMantle\Postmark\ServerConnector}).
 *
 * @see https://postmarkapp.com/developer/api/bounce-api
 */
class GetBounceDumpRequest extends Request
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
        return sprintf('/bounces/%s/dump', rawurlencode((string) $this->bounceId));
    }
}
