<?php

declare(strict_types=1);

namespace LionsMantle\Postmark;

use Saloon\Http\Connector;
use Saloon\Http\Response;
use Saloon\RateLimitPlugin\Contracts\RateLimitStore;
use Saloon\RateLimitPlugin\Helpers\RetryAfterHelper;
use Saloon\RateLimitPlugin\Limit;
use Saloon\RateLimitPlugin\Stores\MemoryStore;
use Saloon\RateLimitPlugin\Traits\HasRateLimits;
use Saloon\Traits\Plugins\AlwaysThrowOnErrors;

/**
 * Shared Postmark connector: base URL, JSON headers, error throwing and rate limiting.
 *
 * Postmark uses two token types, so use {@see ServerConnector} or {@see AccountConnector}.
 *
 * @see https://postmarkapp.com/developer/api/overview
 */
abstract class PostmarkConnector extends Connector
{
    use AlwaysThrowOnErrors;
    use HasRateLimits;

    /**
     * Seconds to block further requests after a 429 that carries no Retry-After header.
     */
    protected const TOO_MANY_ATTEMPTS_BACKOFF = 5;

    /**
     * Resolve the base URL of the Postmark API.
     */
    public function resolveBaseUrl(): string
    {
        return 'https://api.postmarkapp.com';
    }

    /**
     * Headers Postmark requires on every request.
     *
     * @return array<string, string>
     */
    protected function defaultHeaders(): array
    {
        return [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ];
    }

    /**
     * Client-side rate limits. Requests over the limit wait rather than fail.
     *
     * Postmark publishes no fixed limit; override this method to tune it.
     *
     * @return array<Limit>
     */
    protected function resolveLimits(): array
    {
        return [
            Limit::allow(10)->everySeconds(1)->sleep(),
        ];
    }

    /**
     * Store for rate limit state (process-wide memory).
     */
    protected function resolveRateLimitStore(): RateLimitStore
    {
        return new MemoryStore();
    }

    /**
     * Record a 429 so later requests are blocked until Postmark's window passes.
     *
     * Postmark does not document a Retry-After header, so fall back to a short backoff
     * instead of the plugin's 60 second default.
     */
    protected function handleTooManyAttempts(Response $response, Limit $limit): void
    {
        if ($response->status() !== 429) {
            return;
        }

        $limit->exceeded(
            releaseInSeconds: RetryAfterHelper::parse($response->header('Retry-After'))
                ?? static::TOO_MANY_ATTEMPTS_BACKOFF,
        );
    }
}
