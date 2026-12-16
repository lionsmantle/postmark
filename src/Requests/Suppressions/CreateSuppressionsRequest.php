<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\Suppressions;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Suppress addresses on a message stream. Payload: ['Suppressions' => [['EmailAddress' => ...]]].
 *
 * POST /message-streams/{streamId}/suppressions (send with {@see \LionsMantle\Postmark\ServerConnector}).
 *
 * @see https://postmarkapp.com/developer/api/suppressions-api
 */
class CreateSuppressionsRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param string $streamId Stream Id.
     * @param array<mixed> $payload Request body, using Postmark field names.
     */
    public function __construct(
        protected readonly string $streamId,
        protected readonly array $payload,
    ) {
    }

    /**
     * Resolve the endpoint path.
     */
    public function resolveEndpoint(): string
    {
        return sprintf('/message-streams/%s/suppressions', rawurlencode((string) $this->streamId));
    }

    /**
     * Default JSON body.
     *
     * @return array<mixed>
     */
    protected function defaultBody(): array
    {
        return $this->payload;
    }
}
