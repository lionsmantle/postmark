<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\DataRemovals;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Check the status of a data removal request.
 *
 * GET /data-removals/{dataRemovalId} (send with {@see \LionsMantle\Postmark\AccountConnector}).
 *
 * @see https://postmarkapp.com/developer/api/data-removals-api
 */
class GetDataRemovalRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param int $dataRemovalId Data Removal Id.
     */
    public function __construct(
        protected readonly int $dataRemovalId,
    ) {
    }

    /**
     * Resolve the endpoint path.
     */
    public function resolveEndpoint(): string
    {
        return sprintf('/data-removals/%s', rawurlencode((string) $this->dataRemovalId));
    }
}
