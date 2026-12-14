<?php

namespace Tests\SeanJA\StatsCanAPI;

use GuzzleHttp\Psr7\Response;
use SeanJA\StatsCanAPI\Client;
use SeanJA\StatsCanAPI\Exceptions\NotImplementedException;
use SeanJA\StatsCanAPI\Exceptions\RequestException;
use SeanJA\StatsCanAPI\Responses\GetAllCubesList\AllCubesList;
use SeanJA\StatsCanAPI\Responses\GetAllCubesListLite\AllCubesListLite;
use SeanJA\StatsCanAPI\Responses\GetBulkVectorDataByRange\BulkVectorDataByRange;
use SeanJA\StatsCanAPI\Responses\GetChangedCubeList\ChangedCubeList;
use SeanJA\StatsCanAPI\Responses\GetChangedSeriesDataFromCubePidCoordinate\SeriesDataFromCubePidCoordinate;
use SeanJA\StatsCanAPI\Responses\GetChangedSeriesDataFromVector\SeriesDataFromVector;
use SeanJA\StatsCanAPI\Responses\GetCodeSets\CodeSets;
use SeanJA\StatsCanAPI\Responses\GetCubeMetadata\CubeMetadata;
use SeanJA\StatsCanAPI\Responses\GetDataFromCubePidCoordinateAndLatestNPeriods\DataFromCubePidCoordinateAndLatestNPeriods;
use SeanJA\StatsCanAPI\Responses\GetDataFromVectorByReferencePeriodRange\DataFromVectorByReferencePeriodRange;
use SeanJA\StatsCanAPI\Responses\GetDataFromVectorsAndLatestNPeriods\DataFromVectorsAndLatestNPeriods;
use SeanJA\StatsCanAPI\Responses\GetFullTableDownloadCSV\FullTableDownloadCSV;
use SeanJA\StatsCanAPI\Responses\GetFullTableDownloadSDMX\FullTableDownloadSDMX;
use SeanJA\StatsCanAPI\Responses\GetSeriesInfoFromCubePidCoordinate\SeriesInfoFromCubePidCoordinate;
use SeanJA\StatsCanAPI\Responses\GetSeriesInfoFromVector\SeriesInfoFromVector;
use SeanJA\StatsCanAPI\ValueObjects\Coordinate;
use Symfony\Component\Cache\Adapter\ArrayAdapter;

class ClientTest extends TestCase
{
    public function testConstruct()
    {
        $client = new Client(
            new \GuzzleHttp\Client()
        );

        $this->assertInstanceOf(Client::class, $client);
    }

    public function testRequestFails()
    {
        $guzzle = $this->mockGuzzleClient('', 404);
        $client = new Client($guzzle);
        $this->expectException(RequestException::class);
        $client->getAllCubesList();
    }

    public function testInvalidJsonResponseThrowsRequestException()
    {
        $guzzle = $this->mockGuzzleClient('<html>not json</html>');
        $client = new Client($guzzle);

        $this->expectException(RequestException::class);
        $this->expectExceptionMessage('Invalid JSON response');
        $client->getAllCubesList();
    }

    public function testNonArrayJsonResponseThrowsRequestException()
    {
        $guzzle = $this->mockGuzzleClient('"unexpected"');
        $client = new Client($guzzle);

        $this->expectException(RequestException::class);
        $this->expectExceptionMessage('expected a JSON object or array');
        $client->getAllCubesList();
    }

    public function testApiFailedStatusThrowsRequestException()
    {
        $guzzle = $this->mockGuzzleClient(json_encode([
            'status' => 'FAILED',
            'object' => 'Invalid product id',
        ]));
        $client = new Client($guzzle);

        $this->expectException(RequestException::class);
        $this->expectExceptionMessage('WDS API request failed with status FAILED: Invalid product id');
        $client->getFullTableDownloadCSV(33100302);
    }

    public function testApiFailedStatusInsideListThrowsRequestException()
    {
        $guzzle = $this->mockGuzzleClient(json_encode([[
            'status' => 'FAILED',
            'object' => null,
        ]]));
        $client = new Client($guzzle);

        $this->expectException(RequestException::class);
        $this->expectExceptionMessage('WDS API request failed with status FAILED');
        $client->getDataFromCubePidCoordinateAndLatestNPeriods(
            35100003,
            new Coordinate(1, 12),
            3
        );
    }

    public function testNonZeroResponseStatusCodeThrowsRequestException()
    {
        $guzzle = $this->mockGuzzleClient(json_encode([[
            'status' => 'SUCCESS',
            'object' => [
                'responseStatusCode' => 1,
                'productId' => 35100003,
                'coordinate' => '1.12.0.0.0.0.0.0.0.0',
                'vectorId' => 0,
                'vectorDataPoint' => [],
            ],
        ]]));
        $client = new Client($guzzle);

        $this->expectException(RequestException::class);
        $this->expectExceptionMessage('response status code 1');
        $client->getDataFromCubePidCoordinateAndLatestNPeriods(
            35100003,
            new Coordinate(1, 12),
            3
        );
    }

    public function testSuccessStatusWithoutObjectThrowsRequestException()
    {
        $guzzle = $this->mockGuzzleClient(json_encode([
            'status' => 'SUCCESS',
            'object' => null,
        ]));
        $client = new Client($guzzle);

        $this->expectException(RequestException::class);
        $this->expectExceptionMessage('successful status but no response object');
        $client->getFullTableDownloadCSV(33100302);
    }

    public function testGetDataFromVectorsAndLatestNPeriods()
    {
        $guzzle = $this->mockGuzzleClient(
            file_get_contents(__DIR__ . '/samples/getDataFromVectorsAndLatestNPeriods.json')
        );
        $client = new Client($guzzle);
        $result = $client->getDataFromVectorsAndLatestNPeriods(
            32164132,
            3
        );
        $this->assertInstanceOf(DataFromVectorsAndLatestNPeriods::class, $result);
    }

    public function testGetFullTableDownloadCSV()
    {
        $guzzle = $this->mockGuzzleClient(
            file_get_contents(__DIR__ . '/samples/getFullTableDownloadCSV.json')
        );
        $client = new Client($guzzle);
        $result = $client->getFullTableDownloadCSV(
            33100302
        );
        $this->assertInstanceOf(FullTableDownloadCSV::class, $result);
    }

    public function testGetAllCubesList()
    {
        $guzzle = $this->mockGuzzleClient(
            file_get_contents(__DIR__ . '/samples/getAllCubesList.json')
        );
        $client = new Client($guzzle);
        $result = $client->getAllCubesList();
        $this->assertInstanceOf(AllCubesList::class, $result);
    }

    public function testGetCubeMetadata()
    {
        $guzzle = $this->mockGuzzleClient(
            file_get_contents(__DIR__ . '/samples/getCubeMetadata.json')
        );
        $client = new Client($guzzle);
        $result = $client->getCubeMetadata(
            33100302
        );
        $this->assertInstanceOf(CubeMetadata::class, $result);
    }

    public function testGetSeriesInfoFromVector()
    {
        $guzzle = $this->mockGuzzleClient(
            file_get_contents(__DIR__ . '/samples/getSeriesInfoFromVector.json')
        );
        $client = new Client($guzzle);
        $result = $client->getSeriesInfoFromVector(
            32164132
        );
        $this->assertInstanceOf(SeriesInfoFromVector::class, $result);
    }

    public function testGetDataFromVectorByReferencePeriodRange()
    {
        $guzzle = $this->mockGuzzleClient(
            file_get_contents(__DIR__ . '/samples/getDataFromVectorByReferencePeriodRange.json')
        );
        $client = new Client($guzzle);
        $result = $client->getDataFromVectorByReferencePeriodRange(
            [32164132],
            new \DateTimeImmutable('2016-01-01'),
            new \DateTimeImmutable('2017-01-01'),
        );
        $this->assertInstanceOf(DataFromVectorByReferencePeriodRange::class, $result);
    }

    public function testGetCodeSets()
    {
        $guzzle = $this->mockGuzzleClient(
            file_get_contents(__DIR__ . '/samples/getCodeSets.json')
        );
        $client = new Client($guzzle);
        $result = $client->getCodeSets();
        $this->assertInstanceOf(CodeSets::class, $result);
    }

    public function testGetSeriesInfoFromCubePidCoord()
    {
        $guzzle = $this->mockGuzzleClient(
            file_get_contents(__DIR__ . '/samples/getSeriesInfoFromCubePidCoord.json')
        );
        $client = new Client($guzzle);
        $result = $client->getSeriesInfoFromCubePidCoordinate(
            35100003,
            new Coordinate(1,12)
        );
        $this->assertInstanceOf(SeriesInfoFromCubePidCoordinate::class, $result);
    }

    public function testGetChangedCubeList()
    {
        $guzzle = $this->mockGuzzleClient(
            file_get_contents(__DIR__ . '/samples/getChangedCubeList.json')
        );
        $client = new Client($guzzle);
        $result = $client->getChangedCubeList(new \DateTimeImmutable('3 days ago'));
        $this->assertInstanceOf(ChangedCubeList::class, $result);
    }

    public function testGetDataFromCubePidCoordAndLatestNPeriods()
    {
        $guzzle = $this->mockGuzzleClient(
            file_get_contents(__DIR__ . '/samples/getDataFromCubePidCoordAndLatestNPeriods.json')
        );
        $client = new Client($guzzle);
        $result = $client->getDataFromCubePidCoordinateAndLatestNPeriods(
            35100003,
            new Coordinate(1,12),
            3
        );
        $this->assertInstanceOf(DataFromCubePidCoordinateAndLatestNPeriods::class, $result);
    }

    public function testGetBulkVectorDataByRange()
    {
        $guzzle = $this->mockGuzzleClient(
            file_get_contents(__DIR__ . '/samples/getBulkVectorDataByRange.json')
        );
        $client = new Client($guzzle);
        $result = $client->getBulkVectorDataByRange(
            ["74804", "1"],
            new \DateTimeImmutable('2015-12-01T08:30'),
            new \DateTimeImmutable("2018-03-31T19:00")
        );
        $this->assertInstanceOf(BulkVectorDataByRange::class, $result);
    }

    public function testGetFullTableDownloadSDMX()
    {
        $guzzle = $this->mockGuzzleClient(
            file_get_contents(__DIR__ . '/samples/getFullTableDownloadSDMX.json')
        );
        $client = new Client($guzzle);
        $result = $client->getFullTableDownloadSDMX(
            14100287
        );
        $this->assertInstanceOf(FullTableDownloadSDMX::class, $result);
    }

    public function testGetChangedSeriesDataFromCubePidCoordinate()
    {
        $guzzle = $this->mockGuzzleClient(
            file_get_contents(__DIR__ . '/samples/getChangedSeriesDataFromCubePidCoord.json')
        );
        $client = new Client($guzzle);
        $result = $client->getChangedSeriesDataFromCubePidCoordinate(
            35100003,
            new Coordinate(1,12)
        );
        $this->assertInstanceOf(SeriesDataFromCubePidCoordinate::class, $result);
    }

    public function testGetChangedSeriesDataFromVector()
    {
        $guzzle = $this->mockGuzzleClient(
            file_get_contents(__DIR__ . '/samples/getChangedSeriesDataFromVector.json')
        );
        $client = new Client($guzzle);
        $result = $client->getChangedSeriesDataFromVector(
            80691319
        );
        $this->assertInstanceOf(SeriesDataFromVector::class, $result);
    }


    public function testGetAllCubesListLite()
    {
        $guzzle = $this->mockGuzzleClient(
            file_get_contents(__DIR__ . '/samples/getAllCubesListLite.json')
        );
        $client = new Client($guzzle);
        $result = $client->getAllCubesListLite();
        $this->assertInstanceOf(AllCubesListLite::class, $result);
    }

    public function testGetChangedSeriesList()
    {
        $guzzle = $this->mockGuzzleClient(
            file_get_contents(__DIR__ . '/samples/getChangedSeriesList.json')
        );
        $client = new Client($guzzle);
        $this->expectException(NotImplementedException::class);
        $client->getChangedSeriesList(
            new \DateTimeImmutable('yesterday')
        );
    }

    public function testWithCache()
    {
        $guzzle = $this->mockGuzzleClient(
            file_get_contents(__DIR__ . '/samples/getAllCubesListLite.json')
        );
        $client = new Client(
            guzzle: $guzzle,
            cache: new ArrayAdapter()
        );
        $firstResult = $client->getAllCubesListLite();
        // The MockHandler only contains one response. A second call would
        // throw if the cache did not serve it.
        $secondResult = $client->getAllCubesListLite();

        $this->assertInstanceOf(AllCubesListLite::class, $firstResult);
        $this->assertInstanceOf(AllCubesListLite::class, $secondResult);
        $this->assertSame(
            $firstResult[0]->cubeTitleEn,
            $secondResult[0]->cubeTitleEn
        );
    }

    public function testCacheKeySeparatesDifferentPostRequestBodies()
    {
        $firstResponse = json_encode([[
            'status' => 'SUCCESS',
            'object' => ['responseStatusCode' => 0, 'productId' => 11111111],
        ]]);
        $secondResponse = json_encode([[
            'status' => 'SUCCESS',
            'object' => ['responseStatusCode' => 0, 'productId' => 22222222],
        ]]);

        $guzzle = $this->mockGuzzleClientWithResponses([
            new Response(200, [], $firstResponse),
            new Response(200, [], $secondResponse),
        ]);
        $client = new Client(guzzle: $guzzle, cache: new ArrayAdapter());

        $first = $client->send(new \SeanJA\StatsCanAPI\Requests\GetCubeMetadata(11111111));
        $second = $client->send(new \SeanJA\StatsCanAPI\Requests\GetCubeMetadata(22222222));

        $this->assertSame(11111111, $first[0]['object']['productId']);
        $this->assertSame(22222222, $second[0]['object']['productId']);
    }
}
