<?php

namespace Tests\SeanJA\StatsCanAPI\ValueObjects;

use SeanJA\StatsCanAPI\ValueObjects\ProductId;
use Tests\SeanJA\StatsCanAPI\TestCase;

class ProductIdTest extends TestCase
{
    public function testCanConstructShortestProductId()
    {
        $productId = new ProductId(12345678);
        $this->assertInstanceOf(ProductId::class, $productId);
        $this->assertEquals('12', $productId->subject);
        $this->assertEquals('34', $productId->productType);
        $this->assertEquals('5678', $productId->sequentialNumbers);
        $this->assertEquals(null, $productId->tableOrCube);
    }

    public function testCanConstructLongestProductId()
    {
        $productId = new ProductId(1234567890);
        $this->assertInstanceOf(ProductId::class, $productId);
        $this->assertEquals('12', $productId->subject);
        $this->assertEquals('34', $productId->productType);
        $this->assertEquals('5678', $productId->sequentialNumbers);
        $this->assertEquals('90', $productId->tableOrCube);
    }

    public function testCantConstructProductIdOver10Digits()
    {
        $this->expectException(\InvalidArgumentException::class);
        new ProductId(12345678901);
    }

    public function testCantConstructProductIdUnder8Digits()
    {
        $this->expectException(\InvalidArgumentException::class);
        new ProductId(1234567);
    }

    public function testCantConstructNineDigitProductId()
    {
        $this->expectException(\InvalidArgumentException::class);
        new ProductId(100000000);
    }

    public function testCantConstructNegativeProductId()
    {
        $this->expectException(\InvalidArgumentException::class);
        new ProductId(-12345678);
    }

    public function testToStringShort()
    {
        $productId = new ProductId(12345678);
        $this->assertEquals('12345678', (string)$productId);
    }

    public function testToStringLong()
    {
        $productId = new ProductId(1234567890);
        $this->assertEquals('1234567890', (string)$productId);
    }

    public function testJsonSerializeShort()
    {
        $productId = new ProductId(12345678);
        $this->assertEquals(12345678, json_encode($productId));
    }

    public function testJsonSerializeLong()
    {
        $productId = new ProductId(1234567890);
        $this->assertEquals(1234567890, json_encode($productId));
    }

    public function testShortProductIdHasNullTableOrCube()
    {
        $productId = new ProductId(99999999);

        $this->assertSame('99999999', (string)$productId);
        $this->assertNull($productId->tableOrCube);
        $this->assertSame('99', $productId->subject);
        $this->assertSame('99', $productId->productType);
        $this->assertSame('9999', $productId->sequentialNumbers);
        $this->assertSame('99999999', json_encode($productId));
    }

    public function testLongProductIdIncludesTableOrCube()
    {
        $productId = new ProductId(1000000000);

        $this->assertSame('1000000000', (string)$productId);
        $this->assertSame('10', $productId->subject);
        $this->assertSame('00', $productId->productType);
        $this->assertSame('0000', $productId->sequentialNumbers);
        $this->assertSame('00', $productId->tableOrCube);
        $this->assertSame('1000000000', json_encode($productId));
    }

    public function testZeroIsRejectedAsTooShort()
    {
        $this->expectException(\InvalidArgumentException::class);
        new ProductId(0);
    }
}