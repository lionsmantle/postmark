<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\Templates;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get a template by ID or alias.
 *
 * GET /templates/{templateIdOrAlias} (send with {@see \LionsMantle\Postmark\ServerConnector}).
 *
 * @see https://postmarkapp.com/developer/api/templates-api
 */
class GetTemplateRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param int|string $templateIdOrAlias Template Id Or Alias.
     */
    public function __construct(
        protected readonly int|string $templateIdOrAlias,
    ) {
    }

    /**
     * Resolve the endpoint path.
     */
    public function resolveEndpoint(): string
    {
        return sprintf('/templates/%s', rawurlencode((string) $this->templateIdOrAlias));
    }
}
