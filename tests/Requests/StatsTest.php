<?php

declare(strict_types=1);

use LionsMantle\Postmark\AccountConnector;
use LionsMantle\Postmark\Requests\Stats\GetBounceCountsRequest;
use LionsMantle\Postmark\Requests\Stats\GetBrowserPlatformUsageRequest;
use LionsMantle\Postmark\Requests\Stats\GetBrowserUsageRequest;
use LionsMantle\Postmark\Requests\Stats\GetClickCountsRequest;
use LionsMantle\Postmark\Requests\Stats\GetClickLocationRequest;
use LionsMantle\Postmark\Requests\Stats\GetEmailClientUsageRequest;
use LionsMantle\Postmark\Requests\Stats\GetEmailPlatformUsageRequest;
use LionsMantle\Postmark\Requests\Stats\GetOpenCountsRequest;
use LionsMantle\Postmark\Requests\Stats\GetOutboundOverviewRequest;
use LionsMantle\Postmark\Requests\Stats\GetSentCountsRequest;
use LionsMantle\Postmark\Requests\Stats\GetSpamComplaintsRequest;
use LionsMantle\Postmark\Requests\Stats\GetTrackedEmailCountsRequest;
use LionsMantle\Postmark\ServerConnector;

it('sends the documented method, path, query and body', function (Closure $make, string $connector, string $method, string $url, string $body) {
    $sent = sendMocked(new $connector('token'), $make());

    expect($sent->getMethod())->toBe($method)
        ->and((string) $sent->getUri())->toBe('https://api.postmarkapp.com' . $url)
        ->and((string) $sent->getBody())->toBe($body);
})->with([
    'GetOutboundOverviewRequest' => [fn () => new GetOutboundOverviewRequest(['count' => 10, 'offset' => 0]), ServerConnector::class, 'GET', '/stats/outbound?count=10&offset=0', ''],
    'GetSentCountsRequest' => [fn () => new GetSentCountsRequest(['count' => 10, 'offset' => 0]), ServerConnector::class, 'GET', '/stats/outbound/sends?count=10&offset=0', ''],
    'GetBounceCountsRequest' => [fn () => new GetBounceCountsRequest(['count' => 10, 'offset' => 0]), ServerConnector::class, 'GET', '/stats/outbound/bounces?count=10&offset=0', ''],
    'GetSpamComplaintsRequest' => [fn () => new GetSpamComplaintsRequest(['count' => 10, 'offset' => 0]), ServerConnector::class, 'GET', '/stats/outbound/spam?count=10&offset=0', ''],
    'GetTrackedEmailCountsRequest' => [fn () => new GetTrackedEmailCountsRequest(['count' => 10, 'offset' => 0]), ServerConnector::class, 'GET', '/stats/outbound/tracked?count=10&offset=0', ''],
    'GetOpenCountsRequest' => [fn () => new GetOpenCountsRequest(['count' => 10, 'offset' => 0]), ServerConnector::class, 'GET', '/stats/outbound/opens?count=10&offset=0', ''],
    'GetEmailPlatformUsageRequest' => [fn () => new GetEmailPlatformUsageRequest(['count' => 10, 'offset' => 0]), ServerConnector::class, 'GET', '/stats/outbound/opens/platforms?count=10&offset=0', ''],
    'GetEmailClientUsageRequest' => [fn () => new GetEmailClientUsageRequest(['count' => 10, 'offset' => 0]), ServerConnector::class, 'GET', '/stats/outbound/opens/emailclients?count=10&offset=0', ''],
    'GetClickCountsRequest' => [fn () => new GetClickCountsRequest(['count' => 10, 'offset' => 0]), ServerConnector::class, 'GET', '/stats/outbound/clicks?count=10&offset=0', ''],
    'GetBrowserUsageRequest' => [fn () => new GetBrowserUsageRequest(['count' => 10, 'offset' => 0]), ServerConnector::class, 'GET', '/stats/outbound/clicks/browserfamilies?count=10&offset=0', ''],
    'GetBrowserPlatformUsageRequest' => [fn () => new GetBrowserPlatformUsageRequest(['count' => 10, 'offset' => 0]), ServerConnector::class, 'GET', '/stats/outbound/clicks/platforms?count=10&offset=0', ''],
    'GetClickLocationRequest' => [fn () => new GetClickLocationRequest(['count' => 10, 'offset' => 0]), ServerConnector::class, 'GET', '/stats/outbound/clicks/location?count=10&offset=0', ''],
]);
