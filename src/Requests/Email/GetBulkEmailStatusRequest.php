<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\Email;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get the status of a bulk email request.
 *
 * GET /email/bulk/{bulkRequestId} (send with {@see \LionsMantle\Postmark\ServerConnector}).
 *
 * @see https://postmarkapp.com/developer/api/bulk-email
 */
class GetBulkEmailStatusRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param string $bulkRequestId Bulk Request Id.
     */
    public function __construct(
        protected readonly string $bulkRequestId,
    ) {
    }

    /**
     * Resolve the endpoint path.
     */
    public function resolveEndpoint(): string
    {
        return sprintf('/email/bulk/%s', rawurlencode((string) $this->bulkRequestId));
    }
}
