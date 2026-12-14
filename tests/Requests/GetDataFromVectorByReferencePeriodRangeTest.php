<?php

namespace Tests\SeanJA\StatsCanAPI\Requests;

use SeanJA\StatsCanAPI\Requests\GetDataFromVectorByReferencePeriodRange;
use Tests\SeanJA\StatsCanAPI\TestCase;

class GetDataFromVectorByReferencePeriodRangeTest extends TestCase
{
    public function testQueryStringContainsBareCommaSeparatedVectorIds()
    {
        $request = new GetDataFromVectorByReferencePeriodRange(
            ['74804', '1'],
            new \DateTimeImmutable('2015-12-01'),
            new \DateTimeImmutable('2018-03-31')
        );

        $uri = (string)$request()->getUri();

        $this->assertStringContainsString('vectorIds=74804,1&', $uri);
        $this->assertStringNotContainsString('%22', $uri);
        $this->assertStringContainsString('startRefPeriod=2015-12-01', $uri);
        $this->assertStringContainsString('endReferencePeriod=2018-03-31', $uri);
    }

    public function testAcceptsIntegerVectorIds()
    {
        $request = new GetDataFromVectorByReferencePeriodRange(
            [74804, 1],
            new \DateTimeImmutable('2015-12-01'),
            new \DateTimeImmutable('2018-03-31')
        );

        $this->assertStringContainsString(
            'vectorIds=74804,1&',
            (string)$request()->getUri()
        );
    }

    public function testRejectsNonNumericVectorId()
    {
        $request = new GetDataFromVectorByReferencePeriodRange(
            ['not-an-id'],
            new \DateTimeImmutable('2015-12-01'),
            new \DateTimeImmutable('2018-03-31')
        );

        $this->expectException(\InvalidArgumentException::class);
        $request();
    }

    public function testRejectsEmptyVectorIds()
    {
        $request = new GetDataFromVectorByReferencePeriodRange(
            [],
            new \DateTimeImmutable('2015-12-01'),
            new \DateTimeImmutable('2018-03-31')
        );

        $this->expectException(\InvalidArgumentException::class);
        $request();
    }
}
