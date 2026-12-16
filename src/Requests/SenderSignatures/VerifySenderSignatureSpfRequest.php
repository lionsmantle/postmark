<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\SenderSignatures;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Verify a sender signature's SPF record (deprecated by Postmark).
 *
 * POST /senders/{signatureId}/verifyspf (send with {@see \LionsMantle\Postmark\AccountConnector}).
 *
 * @see https://postmarkapp.com/developer/api/signatures-api
 */
class VerifySenderSignatureSpfRequest extends Request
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
        return sprintf('/senders/%s/verifyspf', rawurlencode((string) $this->signatureId));
    }
}
