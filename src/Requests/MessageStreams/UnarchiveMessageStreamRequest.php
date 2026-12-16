<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\MessageStreams;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Unarchive a message stream.
 *
 * POST /message-streams/{streamId}/unarchive (send with {@see \LionsMantle\Postmark\ServerConnector}).
 *
 * @see https://postmarkapp.com/developer/api/message-streams-api
 */
class UnarchiveMessageStreamRequest extends Request
{
    protected Method $method = Method::POST;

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
        return sprintf('/message-streams/%s/unarchive', rawurlencode((string) $this->streamId));
    }
}
