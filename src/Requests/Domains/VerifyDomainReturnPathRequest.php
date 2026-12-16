<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\Domains;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Verify a domain's Return-Path status.
 *
 * PUT /domains/{domainId}/verifyReturnPath (send with {@see \LionsMantle\Postmark\AccountConnector}).
 *
 * @see https://postmarkapp.com/developer/api/domains-api
 */
class VerifyDomainReturnPathRequest extends Request
{
    protected Method $method = Method::PUT;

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
        return sprintf('/domains/%s/verifyReturnPath', rawurlencode((string) $this->domainId));
    }
}
