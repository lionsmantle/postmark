<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\Suppressions;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Dump the suppression list of a message stream.
 *
 * GET /message-streams/{streamId}/suppressions/dump (send with {@see \LionsMantle\Postmark\ServerConnector}).
 *
 * @see https://postmarkapp.com/developer/api/suppressions-api
 */
class GetSuppressionsRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param string $streamId Stream Id.
     * @param array<string, mixed> $queryParams Querystring parameters, using Postmark parameter names.
     */
    public function __construct(
        protected readonly string $streamId,
        protected readonly array $queryParams = [],
    ) {
    }

    /**
     * Resolve the endpoint path.
     */
    public function resolveEndpoint(): string
    {
        return sprintf('/message-streams/%s/suppressions/dump', rawurlencode((string) $this->streamId));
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
