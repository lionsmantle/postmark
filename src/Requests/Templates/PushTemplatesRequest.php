<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\Templates;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Push templates from one server to another.
 *
 * PUT /templates/push (send with {@see \LionsMantle\Postmark\AccountConnector}).
 *
 * @see https://postmarkapp.com/developer/api/templates-api
 */
class PushTemplatesRequest extends Request implements HasBody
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
        return '/templates/push';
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
