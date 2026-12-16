<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\Templates;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Validate template content and render it against a test model.
 *
 * POST /templates/validate (send with {@see \LionsMantle\Postmark\ServerConnector}).
 *
 * @see https://postmarkapp.com/developer/api/templates-api
 */
class ValidateTemplateRequest extends Request implements HasBody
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
        return '/templates/validate';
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
