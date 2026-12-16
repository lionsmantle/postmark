<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\Domains;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete a domain.
 *
 * DELETE /domains/{domainId} (send with {@see \LionsMantle\Postmark\AccountConnector}).
 *
 * @see https://postmarkapp.com/developer/api/domains-api
 */
class DeleteDomainRequest extends Request
{
    protected Method $method = Method::DELETE;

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
