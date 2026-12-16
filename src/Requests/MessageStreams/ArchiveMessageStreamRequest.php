<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\MessageStreams;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Archive a message stream.
 *
 * POST /message-streams/{streamId}/archive (send with {@see \LionsMantle\Postmark\ServerConnector}).
 *
 * @see https://postmarkapp.com/developer/api/message-streams-api
 */
class ArchiveMessageStreamRequest extends Request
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
        return sprintf('/message-streams/%s/archive', rawurlencode((string) $this->streamId));
    }
}
