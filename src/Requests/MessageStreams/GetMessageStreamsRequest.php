<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\MessageStreams;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * List message streams.
 *
 * GET /message-streams (send with {@see \LionsMantle\Postmark\ServerConnector}).
 *
 * @see https://postmarkapp.com/developer/api/message-streams-api
 */
class GetMessageStreamsRequest extends Request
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
        return '/message-streams';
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
