<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\SenderSignatures;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create a sender signature.
 *
 * POST /senders (send with {@see \LionsMantle\Postmark\AccountConnector}).
 *
 * @see https://postmarkapp.com/developer/api/signatures-api
 */
class CreateSenderSignatureRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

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
        return '/senders';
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
