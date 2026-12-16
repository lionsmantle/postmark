<?php

declare(strict_types=1);

use LionsMantle\Postmark\Requests\Email\SendEmailRequest;
use LionsMantle\Postmark\Requests\Servers\GetCurrentServerRequest;
use LionsMantle\Postmark\ServerConnector;
use Saloon\Exceptions\Request\Statuses\UnprocessableEntityException;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\RateLimitPlugin\Exceptions\RateLimitReachedException;

it('throws on a 422 and exposes the Postmark error code', function () {
    $connector = new ServerConnector('token');
    $connector->withMockClient(new MockClient([
        MockResponse::make(['ErrorCode' => 300, 'Message' => "Invalid 'To' address."], 422),
    ]));

    try {
        $connector->send(new SendEmailRequest(['From' => 'a@example.com']));
        $this->fail('Expected exception');
    } catch (UnprocessableEntityException $e) {
        expect($e->getResponse()->json('ErrorCode'))->toBe(300);
    }
});

it('blocks briefly after a 429 without Retry-After instead of the 60 second default', function () {
    $connector = new ServerConnector('token');
    $connector->withMockClient(new MockClient([MockResponse::make([], 429)]));

    try {
        $connector->send(new GetCurrentServerRequest());
        $this->fail('Expected exception');
    } catch (RateLimitReachedException $e) {
        expect($e->getLimit()->getRemainingSeconds())->toBeLessThanOrEqual(5)->toBeGreaterThan(0);
    }

    expect($connector->hasReachedRateLimit())->toBeTrue();
});

it('honours Retry-After on a 429', function () {
    $connector = new ServerConnector('token');
    $connector->withMockClient(new MockClient([MockResponse::make([], 429, ['Retry-After' => '30'])]));

    try {
        $connector->send(new GetCurrentServerRequest());
        $this->fail('Expected exception');
    } catch (RateLimitReachedException $e) {
        expect($e->getLimit()->getRemainingSeconds())->toBeGreaterThan(5);
    }
});
