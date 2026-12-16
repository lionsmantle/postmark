<?php

declare(strict_types=1);

namespace LionsMantle\Postmark\Requests\Templates;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete a template by ID or alias.
 *
 * DELETE /templates/{templateIdOrAlias} (send with {@see \LionsMantle\Postmark\ServerConnector}).
 *
 * @see https://postmarkapp.com/developer/api/templates-api
 */
class DeleteTemplateRequest extends Request
{
    protected Method $method = Method::DELETE;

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
