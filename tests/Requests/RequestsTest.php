<?php

namespace Tests\SeanJA\StatsCanAPI\Requests;

use GuzzleHttp\Psr7\Request;
use SeanJA\StatsCanAPI\Requests\GetAllCubesList;
use SeanJA\StatsCanAPI\Requests\GetAllCubesListLite;
use SeanJA\StatsCanAPI\Requests\GetBulkVectorDataByRange;
use SeanJA\StatsCanAPI\Requests\GetChangedCubeList;
use SeanJA\StatsCanAPI\Requests\GetChangedSeriesDataFromCubePidCoordinate;
use SeanJA\StatsCanAPI\Requests\GetChangedSeriesDataFromVector;
use SeanJA\StatsCanAPI\Requests\GetCodeSets;
use SeanJA\StatsCanAPI\Requests\GetCubeMetadata;
use SeanJA\StatsCanAPI\Requests\GetDataFromCubePidCoordinateAndLatestNPeriods;
use SeanJA\StatsCanAPI\Requests\GetDataFromVectorsAndLatestNPeriods;
use SeanJA\StatsCanAPI\Requests\GetFullTableDownloadCSV;
use SeanJA\StatsCanAPI\Requests\GetFullTableDownloadSDMX;
use SeanJA\StatsCanAPI\Requests\GetSeriesInfoFromCubePidCoordinate;
use SeanJA\StatsCanAPI\Requests\GetSeriesInfoFromVector;
use SeanJA\StatsCanAPI\ValueObjects\Coordinate;
use Tests\SeanJA\StatsCanAPI\TestCase;

class RequestsTest extends TestCase
{
    private const BASE_URI = 'https://www150.statcan.gc.ca/t1/wds/rest/';

    private function decodeJsonBody(Request $request): array
    {
        $this->assertSame('application/json', $request->getHeaderLine('Content-Type'));
        return json_decode((string)$request->getBody(), true, 512, JSON_THROW_ON_ERROR);
    }

    public function testGetAllCubesListRequest()
    {
        $request = (new GetAllCubesList())();

        $this->assertSame('GET', $request->getMethod());
        $this->assertSame(self::BASE_URI . 'getAllCubesList', (string)$request->getUri());
    }

    public function testGetAllCubesListLiteRequest()
    {
        $request = (new GetAllCubesListLite())();

        $this->assertSame('GET', $request->getMethod());
        $this->assertSame(self::BASE_URI . 'getAllCubesListLite', (string)$request->getUri());
    }

    public function testGetCodeSetsRequest()
    {
        $request = (new GetCodeSets())();

        $this->assertSame('GET', $request->getMethod());
        $this->assertSame(self::BASE_URI . 'getCodeSets', (string)$request->getUri());
    }

    public function testGetChangedCubeListRequest()
    {
        $request = (new GetChangedCubeList(new \DateTimeImmutable('2024-04-30')))();

        $this->assertSame('GET', $request->getMethod());
        $this->assertSame(
            self::BASE_URI . 'getChangedCubeList/2024-04-30',
            (string)$request->getUri()
        );
    }

    public function testGetFullTableDownloadCSVRequest()
    {
        $request = (new GetFullTableDownloadCSV(33100302))();

        $this->assertSame('GET', $request->getMethod());
        $this->assertSame(
            self::BASE_URI . 'getFullTableDownloadCSV/33100302/en',
            (string)$request->getUri()
        );
    }

    public function testGetFullTableDownloadSDMXRequest()
    {
        $request = (new GetFullTableDownloadSDMX(14100287))();

        $this->assertSame('GET', $request->getMethod());
        $this->assertSame(
            self::BASE_URI . 'getFullTableDownloadSDMX/14100287',
            (string)$request->getUri()
        );
    }

    public function testGetCubeMetadataRequest()
    {
        $request = (new GetCubeMetadata(33100302))();

        $this->assertSame('POST', $request->getMethod());
        $this->assertSame(self::BASE_URI . 'getCubeMetadata', (string)$request->getUri());
        $this->assertSame(
            [['productId' => 33100302]],
            $this->decodeJsonBody($request)
        );
    }

    public function testGetSeriesInfoFromVectorRequest()
    {
        $request = (new GetSeriesInfoFromVector(32164132))();

        $this->assertSame('POST', $request->getMethod());
        $this->assertSame(self::BASE_URI . 'getSeriesInfoFromVector', (string)$request->getUri());
        $this->assertSame(
            [['vectorId' => 32164132]],
            $this->decodeJsonBody($request)
        );
    }

    public function testGetSeriesInfoFromCubePidCoordinateRequest()
    {
        $request = (new GetSeriesInfoFromCubePidCoordinate(
            35100003,
            new Coordinate(1, 12)
        ))();

        $this->assertSame('POST', $request->getMethod());
        $this->assertSame(self::BASE_URI . 'getSeriesInfoFromCubePidCoord', (string)$request->getUri());
        $this->assertSame(
            [[
                'productId' => 35100003,
                'coordinate' => '1.12.0.0.0.0.0.0.0.0',
            ]],
            $this->decodeJsonBody($request)
        );
    }

    public function testGetChangedSeriesDataFromCubePidCoordinateRequest()
    {
        $request = (new GetChangedSeriesDataFromCubePidCoordinate(
            35100003,
            new Coordinate(1, 12)
        ))();

        $this->assertSame('POST', $request->getMethod());
        $this->assertSame(
            self::BASE_URI . 'getChangedSeriesDataFromCubePidCoord',
            (string)$request->getUri()
        );
        $this->assertSame(
            [[
                'productId' => 35100003,
                'coordinate' => '1.12.0.0.0.0.0.0.0.0',
            ]],
            $this->decodeJsonBody($request)
        );
    }

    public function testGetChangedSeriesDataFromVectorRequest()
    {
        $request = (new GetChangedSeriesDataFromVector(80691319))();

        $this->assertSame('POST', $request->getMethod());
        $this->assertSame(
            self::BASE_URI . 'getChangedSeriesDataFromVector',
            (string)$request->getUri()
        );
        $this->assertSame(
            [['vectorId' => 80691319]],
            $this->decodeJsonBody($request)
        );
    }

    public function testGetDataFromCubePidCoordinateAndLatestNPeriodsRequest()
    {
        $request = (new GetDataFromCubePidCoordinateAndLatestNPeriods(
            35100003,
            new Coordinate(1, 12),
            3
        ))();

        $this->assertSame('POST', $request->getMethod());
        $this->assertSame(
            self::BASE_URI . 'getDataFromCubePidCoordAndLatestNPeriods',
            (string)$request->getUri()
        );
        $this->assertSame(
            [[
                'productId' => 35100003,
                'coordinate' => '1.12.0.0.0.0.0.0.0.0',
                'latestN' => 3,
            ]],
            $this->decodeJsonBody($request)
        );
    }

    public function testGetDataFromVectorsAndLatestNPeriodsRequest()
    {
        $request = (new GetDataFromVectorsAndLatestNPeriods(32164132, 3))();

        $this->assertSame('POST', $request->getMethod());
        $this->assertSame(
            self::BASE_URI . 'getDataFromVectorsAndLatestNPeriods',
            (string)$request->getUri()
        );
        $this->assertSame(
            [[
                'vectorId' => 32164132,
                'latestN' => 3,
            ]],
            $this->decodeJsonBody($request)
        );
    }

    public function testGetBulkVectorDataByRangeRequest()
    {
        $request = (new GetBulkVectorDataByRange(
            [74804, 1],
            new \DateTimeImmutable('2015-12-01T08:30'),
            new \DateTimeImmutable('2018-03-31T19:00')
        ))();

        $this->assertSame('POST', $request->getMethod());
        $this->assertSame(
            self::BASE_URI . 'getBulkVectorDataByRange',
            (string)$request->getUri()
        );
        $this->assertSame(
            [[
                'vectorIds' => [74804, 1],
                'startDataPointReleaseDate' => '2015-12-01T08:30',
                'endDataPointReleaseDate' => '2018-03-31T19:00',
            ]],
            $this->decodeJsonBody($request)
        );
    }
}
