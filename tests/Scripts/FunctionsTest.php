<?php

namespace Tests\SeanJA\StatsCanAPI\Scripts;

use Tests\SeanJA\StatsCanAPI\TestCase;

require_once __DIR__ . '/../../scripts/functions.php';

class FunctionsTest extends TestCase
{
    public function testStripAccentsRemovesCommonFrenchAccents()
    {
        $this->assertSame('Quebec', stripAccents('Québec'));
        $this->assertSame('Montreal', stripAccents('Montréal'));
        $this->assertSame('Geographie', stripAccents('Géographie'));
        $this->assertSame('Plain ASCII 123', stripAccents('Plain ASCII 123'));
    }

    public function testNormalizeDescriptionProducesEnumCaseName()
    {
        $this->assertSame(
            'QUEBEC_TEST_VALUE_EQUALS_1',
            normalizeDescription('Québec - Test / Value = 1')
        );
        $this->assertSame(
            'WORD_WITH_A_B_C',
            normalizeDescription('Word with a.b/c')
        );
    }

    public function testNormalizeDescriptionHandlesEmptyAndNumericInputs()
    {
        $this->assertSame('NONE', normalizeDescription(null));
        $this->assertSame('NONE', normalizeDescription(''));
        $this->assertSame('NONE', normalizeDescription('   '));
        $this->assertSame('NONE', normalizeDescription('!!!'));
        $this->assertSame('_123', normalizeDescription('123'));
        $this->assertSame('_2_ITEMS', normalizeDescription('2 items'));
    }

    public function testBuildCaseFormatsEnumCase()
    {
        $this->assertSame(
            '    case MY_CASE = 42;' . PHP_EOL,
            buildCase('MY_CASE', 42)
        );
    }
}
