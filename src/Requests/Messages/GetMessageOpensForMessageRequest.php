<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\Messages;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get opens for a single message. Requires count and offset.
 *
 * GET /messages/outbound/opens/{messageId} (send with {@see \LionsMantle\Postmark\ServerConnector}).
 *
 * @see https://postmarkapp.com/developer/api/messages-api
 */
class GetMessageOpensForMessageRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param string $messageId Message Id.
     * @param array<string, mixed> $queryParams Querystring parameters, using Postmark parameter names.
     */
    public function __construct(
        protected readonly string $messageId,
        protected readonly array $queryParams = [],
    ) {
    }

    /**
     * Resolve the endpoint path.
     */
    public function resolveEndpoint(): string
    {
        return sprintf('/messages/outbound/opens/%s', rawurlencode((string) $this->messageId));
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
