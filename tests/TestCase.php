<?php

namespace Tests\SeanJA\StatsCanAPI;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase as PHPUnitTestCase;

class TestCase extends PHPUnitTestCase
{
    /**
     * @param string $body
     * @param int $statusCode
     * @return GuzzleClient
     */
    public function mockGuzzleClient(string $body, int $statusCode = 200): GuzzleClient
    {
        return $this->mockGuzzleClientWithResponses([
            new Response($statusCode, [], $body)
        ]);
    }

    /**
     * @param array<int, Response> $responses
     * @return GuzzleClient
     */
    public function mockGuzzleClientWithResponses(array $responses): GuzzleClient
    {
        $mock = MockHandler::createWithMiddleware($responses);
        $handlerStack = HandlerStack::create($mock);

        return new GuzzleClient([
            'handler' => $handlerStack
        ]);
    }
}