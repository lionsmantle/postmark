<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\SenderSignatures;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Resend a sender signature confirmation email.
 *
 * POST /senders/{signatureId}/resend (send with {@see \LionsMantle\Postmark\AccountConnector}).
 *
 * @see https://postmarkapp.com/developer/api/signatures-api
 */
class ResendSenderSignatureConfirmationRequest extends Request
{
    protected Method $method = Method::POST;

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
        return sprintf('/senders/%s/resend', rawurlencode((string) $this->signatureId));
    }
}
