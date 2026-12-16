<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\SenderSignatures;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Edit a sender signature.
 *
 * PUT /senders/{signatureId} (send with {@see \LionsMantle\Postmark\AccountConnector}).
 *
 * @see https://postmarkapp.com/developer/api/signatures-api
 */
class UpdateSenderSignatureRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    /**
     * @param int $signatureId Signature Id.
     * @param array<mixed> $payload Request body, using Postmark field names.
     */
    public function __construct(
        protected readonly int $signatureId,
        protected readonly array $payload,
    ) {
    }

    /**
     * Resolve the endpoint path.
     */
    public function resolveEndpoint(): string
    {
        return sprintf('/senders/%s', rawurlencode((string) $this->signatureId));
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
