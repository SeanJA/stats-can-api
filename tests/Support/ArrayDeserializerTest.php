<?php

namespace Tests\SeanJA\StatsCanAPI\Support;

use SeanJA\StatsCanAPI\Support\ArrayDeserializer;
use Tests\SeanJA\StatsCanAPI\TestCase;

class ArrayDeserializerTest extends TestCase
{
    public function testFiltersUnknownKeysAndKeepsConstructorParameters()
    {
        $filtered = ArrayDeserializer::filterConstructorArgs(
            ArrayDeserializerFixture::class,
            ['first' => 'a', 'second' => 2, 'extra' => 'ignored']
        );

        $this->assertSame(['first' => 'a', 'second' => 2], $filtered);
    }

    public function testFiltersMissingOptionalKeys()
    {
        $filtered = ArrayDeserializer::filterConstructorArgs(
            ArrayDeserializerFixture::class,
            ['first' => 'a', 'extra' => 'ignored']
        );

        $this->assertSame(['first' => 'a'], $filtered);
    }

    public function testCachesAllowedKeysBetweenCalls()
    {
        $first = ArrayDeserializer::filterConstructorArgs(
            ArrayDeserializerFixture::class,
            ['first' => 'a']
        );
        $second = ArrayDeserializer::filterConstructorArgs(
            ArrayDeserializerFixture::class,
            ['first' => 'b']
        );

        $this->assertSame(['first' => 'a'], $first);
        $this->assertSame(['first' => 'b'], $second);
    }

    public function testClassWithoutConstructorReturnsEmptyArray()
    {
        $this->assertSame(
            [],
            ArrayDeserializer::filterConstructorArgs(\stdClass::class, ['anything' => true])
        );
    }
}

class ArrayDeserializerFixture
{
    public function __construct(
        public string $first,
        public int $second = 0
    )
    {
    }
}
