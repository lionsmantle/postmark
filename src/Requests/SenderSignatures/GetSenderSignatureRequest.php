<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\SenderSignatures;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get a sender signature's details.
 *
 * GET /senders/{signatureId} (send with {@see \LionsMantle\Postmark\AccountConnector}).
 *
 * @see https://postmarkapp.com/developer/api/signatures-api
 */
class GetSenderSignatureRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param int $signatureId Signature Id.
     */
    public function __construct(
        protected readonly int $signatureId,
    ) {
    }

    /**
     * Resolve the endpoint path.
     */
    public function resolveEndpoint(): string
    {
        return sprintf('/senders/%s', rawurlencode((string) $this->signatureId));
    }
}
