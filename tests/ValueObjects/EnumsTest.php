<?php

namespace Tests\SeanJA\StatsCanAPI\ValueObjects;

use SeanJA\StatsCanAPI\ValueObjects\Enums\GeographyEnum;
use SeanJA\StatsCanAPI\ValueObjects\Enums\ProductIdEnum;
use Tests\SeanJA\StatsCanAPI\TestCase;

class EnumsTest extends TestCase
{
    public function testAllEnumFilesContainValidBackedIntEnums()
    {
        $files = glob(__DIR__ . '/../../src/ValueObjects/Enums/*.php');
        $this->assertNotEmpty($files);

        foreach ($files as $file) {
            $enumName = 'SeanJA\\StatsCanAPI\\ValueObjects\\Enums\\' . basename($file, '.php');
            $this->assertTrue(enum_exists($enumName), "Enum {$enumName} should exist");

            $reflection = new \ReflectionEnum($enumName);
            $this->assertTrue($reflection->isBacked(), "Enum {$enumName} should be backed");
            $this->assertSame('int', (string)$reflection->getBackingType());

            $cases = $reflection->getCases();
            $this->assertNotEmpty($cases, "Enum {$enumName} should have cases");

            $values = [];
            foreach ($cases as $case) {
                $value = $case->getBackingValue();
                $this->assertIsInt($value);
                $this->assertNotContains($value, $values, "Duplicate value in {$enumName}");
                $values[] = $value;
            }

            $firstValue = $cases[0]->getBackingValue();
            $instance = $enumName::from($firstValue);
            $this->assertInstanceOf($enumName, $instance);
            $this->assertSame($firstValue, $instance->value);
        }
    }

    public function testGeographyEnumValues()
    {
        $this->assertSame(2, GeographyEnum::ST_JOHNS_NEWFOUNDLAND_AND_LABRADOR->value);
        $this->assertSame(6, GeographyEnum::QUBEC_QUEBEC->value);
        $this->assertSame(20, GeographyEnum::CANADA->value);
        $this->assertSame(GeographyEnum::CANADA, GeographyEnum::from(20));
        $this->assertNull(GeographyEnum::tryFrom(999));
    }

    public function testProductIdEnumCasesMapToProductIds()
    {
        $this->assertGreaterThan(0, count(ProductIdEnum::cases()));
        $case = ProductIdEnum::from(10100001);
        $this->assertSame(10100001, $case->value);
    }
}
