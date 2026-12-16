<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\MessageStreams;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get a message stream.
 *
 * GET /message-streams/{streamId} (send with {@see \LionsMantle\Postmark\ServerConnector}).
 *
 * @see https://postmarkapp.com/developer/api/message-streams-api
 */
class GetMessageStreamRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param string $streamId Stream Id.
     */
    public function __construct(
        protected readonly string $streamId,
    ) {
    }

    /**
     * Resolve the endpoint path.
     */
    public function resolveEndpoint(): string
    {
        return sprintf('/message-streams/%s', rawurlencode((string) $this->streamId));
    }
}
