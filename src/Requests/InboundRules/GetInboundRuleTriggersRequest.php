<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\InboundRules;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * List inbound rule triggers. Requires count and offset.
 *
 * GET /triggers/inboundrules (send with {@see \LionsMantle\Postmark\ServerConnector}).
 *
 * @see https://postmarkapp.com/developer/api/inbound-rules-triggers-api
 */
class GetInboundRuleTriggersRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param array<string, mixed> $queryParams Querystring parameters, using Postmark parameter names.
     */
    public function __construct(
        protected readonly array $queryParams = [],
    ) {
    }

    /**
     * Resolve the endpoint path.
     */
    public function resolveEndpoint(): string
    {
        return '/triggers/inboundrules';
    }

    /**
     * Default querystring parameters.
     *
     * @return array<string, mixed>
     */
    protected function defaultQuery(): array
    {
        return $this->queryParams;
    }
}
