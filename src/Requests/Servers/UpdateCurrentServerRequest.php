<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\Servers;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Edit the server the server token belongs to.
 *
 * PUT /server (send with {@see \LionsMantle\Postmark\ServerConnector}).
 *
 * @see https://postmarkapp.com/developer/api/server-api
 */
class UpdateCurrentServerRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    /**
     * @param array<mixed> $payload Request body, using Postmark field names.
     */
    public function __construct(
        protected readonly array $payload,
    ) {
    }

    /**
     * Resolve the endpoint path.
     */
    public function resolveEndpoint(): string
    {
        return '/server';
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
