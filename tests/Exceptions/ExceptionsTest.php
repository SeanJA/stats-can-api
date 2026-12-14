<?php

namespace Tests\SeanJA\StatsCanAPI\Exceptions;

use SeanJA\StatsCanAPI\Exceptions\Exception;
use SeanJA\StatsCanAPI\Exceptions\NotImplementedException;
use SeanJA\StatsCanAPI\Exceptions\RequestException;
use Tests\SeanJA\StatsCanAPI\TestCase;

class ExceptionsTest extends TestCase
{
    public function testExceptionHierarchy()
    {
        $exception = new Exception('base');
        $request = new RequestException('request', 404);
        $notImplemented = new NotImplementedException('not implemented');

        $this->assertInstanceOf(\Exception::class, $exception);
        $this->assertInstanceOf(Exception::class, $request);
        $this->assertInstanceOf(Exception::class, $notImplemented);
        $this->assertSame('request', $request->getMessage());
        $this->assertSame(404, $request->getCode());
        $this->assertSame('not implemented', $notImplemented->getMessage());
    }
}
