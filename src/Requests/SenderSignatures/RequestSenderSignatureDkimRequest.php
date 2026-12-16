<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\SenderSignatures;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Request a new DKIM key for a sender signature (deprecated by Postmark).
 *
 * POST /senders/{signatureId}/requestnewdkim (send with {@see \LionsMantle\Postmark\AccountConnector}).
 *
 * @see https://postmarkapp.com/developer/api/signatures-api
 */
class RequestSenderSignatureDkimRequest extends Request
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
        return sprintf('/senders/%s/requestnewdkim', rawurlencode((string) $this->signatureId));
    }
}
