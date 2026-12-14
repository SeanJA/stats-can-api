<?php

namespace Tests\SeanJA\StatsCanAPI\ValueObjects;

use SeanJA\StatsCanAPI\ValueObjects\Coordinate;
use Tests\SeanJA\StatsCanAPI\TestCase;

class CoordinateTest extends TestCase
{
    public function testCanConstruct()
    {
        $coordinate = new Coordinate();
        $this->assertInstanceOf(Coordinate::class, $coordinate);
    }

    public function testCanConstructWithAllParams()
    {
        $coordinate = new Coordinate(
            1, 2, 3, 4, 5, 6, 7, 8, 9, 10
        );
        $this->assertInstanceOf(Coordinate::class, $coordinate);
    }

    public function testCannotConstructWithInvalidCoordinate()
    {
        $this->expectException(\Error::class);
        new Coordinate("test");
    }

    public function testGetValue()
    {
        $coordinate = new Coordinate(1);
        $this->assertEquals('1.0.0.0.0.0.0.0.0.0', $coordinate->getValue());
    }

    public function testGetValueSet10th()
    {
        $coordinate = new Coordinate(dimension1: 1, dimension10: 10);
        $this->assertEquals('1.0.0.0.0.0.0.0.0.10', $coordinate->getValue());
    }

    public function testSetDimension()
    {
        $coordinate = new Coordinate(dimension1: 1, dimension10: 10);
        $this->assertEquals('1.0.0.0.0.0.0.0.0.10', $coordinate->getValue());
        $coordinate->setDimension(10, 20);
        $this->assertEquals('1.0.0.0.0.0.0.0.0.20', $coordinate->getValue());
    }

    public function testSetDimensionRejectsPositionBelowOne()
    {
        $this->expectException(\InvalidArgumentException::class);
        (new Coordinate())->setDimension(0, 5);
    }

    public function testSetDimensionRejectsPositionAboveTen()
    {
        $this->expectException(\InvalidArgumentException::class);
        (new Coordinate())->setDimension(11, 5);
    }

    public function testDeserializeCoordinateString()
    {
        $coordinate = Coordinate::deserialize('1.12.0.0.0.0.0.0.0.0');
        $this->assertEquals('1.12.0.0.0.0.0.0.0.0', $coordinate->getValue());
    }

    public function testDeserializeRejectsMoreThanTenDimensions()
    {
        $this->expectException(\InvalidArgumentException::class);
        Coordinate::deserialize('1.2.3.4.5.6.7.8.9.10.11');
    }

    public function testDeserializeRejectsNonNumericDimension()
    {
        $this->expectException(\InvalidArgumentException::class);
        Coordinate::deserialize('1.test.0.0.0.0.0.0.0.0');
    }

    public function testDefaultCoordinateIsAllZeroes()
    {
        $this->assertSame(
            '0.0.0.0.0.0.0.0.0.0',
            (new Coordinate())->getValue()
        );
    }

    public function testJsonSerializeReturnsCoordinateString()
    {
        $coordinate = new Coordinate(1, 12, 3);

        $this->assertSame('1.12.3.0.0.0.0.0.0.0', $coordinate->jsonSerialize());
        $this->assertSame('"1.12.3.0.0.0.0.0.0.0"', json_encode($coordinate));
    }

    public function testDeserializePadsMissingDimensionsWithZeroes()
    {
        $coordinate = Coordinate::deserialize('1.12');

        $this->assertSame('1.12.0.0.0.0.0.0.0.0', $coordinate->getValue());
    }

    public function testDeserializeRejectsNegativeDimension()
    {
        $this->expectException(\InvalidArgumentException::class);
        Coordinate::deserialize('-1.0.0.0.0.0.0.0.0.0');
    }

    public function testDeserializeRejectsNonStringInput()
    {
        $this->expectException(\InvalidArgumentException::class);
        Coordinate::deserialize(123);
    }

    public function testDeserializeRejectsEmptySegment()
    {
        $this->expectException(\InvalidArgumentException::class);
        Coordinate::deserialize('1..0.0.0.0.0.0.0.0');
    }

    public function testSetDimensionPositionOne()
    {
        $coordinate = new Coordinate();
        $coordinate->setDimension(1, 42);

        $this->assertSame('42.0.0.0.0.0.0.0.0.0', $coordinate->getValue());
    }
}