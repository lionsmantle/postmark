<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\Bounces;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Reactivate a bounced address so it can receive email again.
 *
 * PUT /bounces/{bounceId}/activate (send with {@see \LionsMantle\Postmark\ServerConnector}).
 *
 * @see https://postmarkapp.com/developer/api/bounce-api
 */
class ActivateBounceRequest extends Request
{
    protected Method $method = Method::PUT;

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
        return sprintf('/bounces/%s/activate', rawurlencode((string) $this->bounceId));
    }
}
