<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\Domains;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get a domain's details.
 *
 * GET /domains/{domainId} (send with {@see \LionsMantle\Postmark\AccountConnector}).
 *
 * @see https://postmarkapp.com/developer/api/domains-api
 */
class GetDomainRequest extends Request
{
    protected Method $method = Method::GET;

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
        return sprintf('/domains/%s', rawurlencode((string) $this->domainId));
    }
}
