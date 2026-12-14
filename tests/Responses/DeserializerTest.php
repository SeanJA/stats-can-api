<?php

namespace Tests\SeanJA\StatsCanAPI\Responses;

use SeanJA\StatsCanAPI\Responses\GetCodeSets\CodeSets;
use SeanJA\StatsCanAPI\Responses\GetCubeMetadata\CubeMetadata;
use SeanJA\StatsCanAPI\Responses\GetDataFromCubePidCoordinateAndLatestNPeriods\DataFromCubePidCoordinateAndLatestNPeriods;
use SeanJA\StatsCanAPI\Responses\GetSeriesInfoFromVector\SeriesInfoFromVector;
use Tests\SeanJA\StatsCanAPI\TestCase;

class DeserializerTest extends TestCase
{
    public function testCubeMetadataIgnoresUnknownApiFields()
    {
        $response = json_decode(
            file_get_contents(__DIR__ . '/../samples/getCubeMetadata.json'),
            true
        );
        $response[0]['object']['newApiField'] = 'ignored';
        $response[0]['object']['dimension'][0]['newDimensionField'] = 'ignored';
        $response[0]['object']['dimension'][0]['member'][0]['newMemberField'] = 'ignored';

        $metadata = CubeMetadata::fromResponse($response);

        $this->assertInstanceOf(CubeMetadata::class, $metadata);
        $this->assertSame(33100302, $metadata->productId->value);
        $this->assertSame('ignored', $response[0]['object']['newApiField']);
        $this->assertNotNull($metadata->dimension[0]->member[0]->memberNameEn);
    }

    public function testSeriesInfoIgnoresUnknownApiFields()
    {
        $response = json_decode(
            file_get_contents(__DIR__ . '/../samples/getSeriesInfoFromVector.json'),
            true
        );
        $response[0]['object']['newApiField'] = 'ignored';

        $seriesInfo = SeriesInfoFromVector::fromResponse($response);

        $this->assertInstanceOf(SeriesInfoFromVector::class, $seriesInfo);
        $this->assertSame(32164132, $seriesInfo->vectorId);
    }

    public function testCodeSetsIgnoresUnknownApiFields()
    {
        $response = json_decode(
            file_get_contents(__DIR__ . '/../samples/getCodeSets.json'),
            true
        );
        $response['object']['newCodeSet'] = ['ignored'];
        $response['object']['scalar'][0]['newField'] = 'ignored';

        $codeSets = CodeSets::fromResponse($response);

        $this->assertInstanceOf(CodeSets::class, $codeSets);
        $this->assertGreaterThan(0, count($codeSets->scalars));
    }

    public function testVectorDataPointValuePreservesDecimalString()
    {
        $response = json_decode(
            file_get_contents(__DIR__ . '/../samples/getDataFromCubePidCoordAndLatestNPeriods.json'),
            true
        );

        $data = DataFromCubePidCoordinateAndLatestNPeriods::fromResponse($response);

        $this->assertSame('33.65', $data->vectorDataPoints[0]->value);
    }

    public function testVectorDataPointNullValueStaysNull()
    {
        $response = json_decode(
            file_get_contents(__DIR__ . '/../samples/getDataFromCubePidCoordAndLatestNPeriods.json'),
            true
        );
        $response[0]['object']['vectorDataPoint'][0]['value'] = null;

        $data = DataFromCubePidCoordinateAndLatestNPeriods::fromResponse($response);

        $this->assertNull($data->vectorDataPoints[0]->value);
    }

    public function testVectorDataPointIgnoresUnknownApiField()
    {
        $response = json_decode(
            file_get_contents(__DIR__ . '/../samples/getDataFromCubePidCoordAndLatestNPeriods.json'),
            true
        );
        $response[0]['object']['newApiField'] = 'ignored';
        $response[0]['object']['vectorDataPoint'][0]['newPointField'] = 'ignored';

        $data = DataFromCubePidCoordinateAndLatestNPeriods::fromResponse($response);

        $this->assertSame('33.65', $data->vectorDataPoints[0]->value);
    }
}
