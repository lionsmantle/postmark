<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\Domains;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Rotate a domain's DKIM keys.
 *
 * POST /domains/{domainId}/rotatedkim (send with {@see \LionsMantle\Postmark\AccountConnector}).
 *
 * @see https://postmarkapp.com/developer/api/domains-api
 */
class RotateDomainDkimRequest extends Request
{
    protected Method $method = Method::POST;

    /**
     * @param int $domainId Domain Id.
     */
    public function __construct(
        protected readonly int $domainId,
    ) {
    }

    /**
     * Resolve the endpoint path.
     */
    public function resolveEndpoint(): string
    {
        return sprintf('/domains/%s/rotatedkim', rawurlencode((string) $this->domainId));
    }
}
