<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\Domains;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Edit a domain.
 *
 * PUT /domains/{domainId} (send with {@see \LionsMantle\Postmark\AccountConnector}).
 *
 * @see https://postmarkapp.com/developer/api/domains-api
 */
class UpdateDomainRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    /**
     * @param int $domainId Domain Id.
     * @param array<mixed> $payload Request body, using Postmark field names.
     */
    public function __construct(
        protected readonly int $domainId,
        protected readonly array $payload,
    ) {
    }

    /**
     * Resolve the endpoint path.
     */
    public function resolveEndpoint(): string
    {
        return sprintf('/domains/%s', rawurlencode((string) $this->domainId));
    }

    /**
     * Default JSON body.
     *
     * @return array<mixed>
     */
    protected function defaultBody(): array
    {
        return $this->payload;
    }
}
