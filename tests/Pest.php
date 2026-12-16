<?php

declare(strict_types=1);

use LionsMantle\Postmark\PostmarkConnector;
use Psr\Http\Message\RequestInterface;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\Request;
use Saloon\RateLimitPlugin\Stores\MemoryStore;

uses()->beforeEach(function () {
    MockClient::destroyGlobal();
    MemoryStore::clear();
})->in(__DIR__);

/**
 * Send a request through a connector against a mocked 200 response and return the PSR request that went out.
 */
function sendMocked(PostmarkConnector $connector, Request $request): RequestInterface
{
    $connector->useRateLimitPlugin(false);
    $connector->withMockClient(new MockClient([MockResponse::make([])]));

    return $connector->send($request)->getPsrRequest();
}
