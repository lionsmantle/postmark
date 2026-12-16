<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\Templates;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Edit a template by ID or alias.
 *
 * PUT /templates/{templateIdOrAlias} (send with {@see \LionsMantle\Postmark\ServerConnector}).
 *
 * @see https://postmarkapp.com/developer/api/templates-api
 */
class UpdateTemplateRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    /**
     * @param int|string $templateIdOrAlias Template Id Or Alias.
     * @param array<mixed> $payload Request body, using Postmark field names.
     */
    public function __construct(
        protected readonly int|string $templateIdOrAlias,
        protected readonly array $payload,
    ) {
    }

    /**
     * Resolve the endpoint path.
     */
    public function resolveEndpoint(): string
    {
        return sprintf('/templates/%s', rawurlencode((string) $this->templateIdOrAlias));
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
