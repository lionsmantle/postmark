<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\Email;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * List bulk email requests.
 *
 * GET /email/bulk (send with {@see \LionsMantle\Postmark\ServerConnector}).
 *
 * @see https://postmarkapp.com/developer/api/bulk-email
 */
class GetBulkEmailsRequest extends Request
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
        return '/email/bulk';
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
