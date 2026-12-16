<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\SenderSignatures;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete a sender signature.
 *
 * DELETE /senders/{signatureId} (send with {@see \LionsMantle\Postmark\AccountConnector}).
 *
 * @see https://postmarkapp.com/developer/api/signatures-api
 */
class DeleteSenderSignatureRequest extends Request
{
    protected Method $method = Method::DELETE;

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
