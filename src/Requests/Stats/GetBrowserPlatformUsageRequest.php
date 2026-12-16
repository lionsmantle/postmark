<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\Stats;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get browser platform usage.
 *
 * GET /stats/outbound/clicks/platforms (send with {@see \LionsMantle\Postmark\ServerConnector}).
 *
 * @see https://postmarkapp.com/developer/api/stats-api
 */
class GetBrowserPlatformUsageRequest extends Request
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
        return '/stats/outbound/clicks/platforms';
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
