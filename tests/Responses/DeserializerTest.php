<?php

namespace Tests\SeanJA\StatsCanAPI\Responses;

use SeanJA\StatsCanAPI\Responses\GetAllCubesList\AllCubesList;
use SeanJA\StatsCanAPI\Responses\GetAllCubesList\Cube;
use SeanJA\StatsCanAPI\Responses\GetAllCubesListLite\AllCubesListLite;
use SeanJA\StatsCanAPI\Responses\GetBulkVectorDataByRange\BulkVectorDataByRange;
use SeanJA\StatsCanAPI\Responses\GetBulkVectorDataByRange\VectorDataByRange;
use SeanJA\StatsCanAPI\Responses\GetChangedCubeList\ChangedCube;
use SeanJA\StatsCanAPI\Responses\GetChangedCubeList\ChangedCubeList;
use SeanJA\StatsCanAPI\Responses\GetChangedSeriesDataFromCubePidCoordinate\SeriesDataFromCubePidCoordinate;
use SeanJA\StatsCanAPI\Responses\GetChangedSeriesDataFromVector\SeriesDataFromVector;
use SeanJA\StatsCanAPI\Responses\GetCodeSets\ClassificationTypes\ClassificationType;
use SeanJA\StatsCanAPI\Responses\GetCodeSets\ClassificationTypes\ClassificationTypes;
use SeanJA\StatsCanAPI\Responses\GetCodeSets\CodeSets;
use SeanJA\StatsCanAPI\Responses\GetCodeSets\Frequencies\Frequencies;
use SeanJA\StatsCanAPI\Responses\GetCodeSets\Frequencies\Frequency;
use SeanJA\StatsCanAPI\Responses\GetCodeSets\Scalars\Scalar;
use SeanJA\StatsCanAPI\Responses\GetCodeSets\Scalars\Scalars;
use SeanJA\StatsCanAPI\Responses\GetCodeSets\SecurityLevels\SecurityLevel;
use SeanJA\StatsCanAPI\Responses\GetCodeSets\SecurityLevels\SecurityLevels;
use SeanJA\StatsCanAPI\Responses\GetCodeSets\Statuses\Status;
use SeanJA\StatsCanAPI\Responses\GetCodeSets\Statuses\Statuses;
use SeanJA\StatsCanAPI\Responses\GetCodeSets\Subjects\Subject;
use SeanJA\StatsCanAPI\Responses\GetCodeSets\Subjects\Subjects;
use SeanJA\StatsCanAPI\Responses\GetCodeSets\Surveys\Survey;
use SeanJA\StatsCanAPI\Responses\GetCodeSets\Surveys\Surveys;
use SeanJA\StatsCanAPI\Responses\GetCodeSets\Symbols\Symbol;
use SeanJA\StatsCanAPI\Responses\GetCodeSets\Symbols\Symbols;
use SeanJA\StatsCanAPI\Responses\GetCodeSets\Terminateds\Terminated;
use SeanJA\StatsCanAPI\Responses\GetCodeSets\Terminateds\Terminateds;
use SeanJA\StatsCanAPI\Responses\GetCodeSets\UOMS\UOM;
use SeanJA\StatsCanAPI\Responses\GetCodeSets\UOMS\UOMS;
use SeanJA\StatsCanAPI\Responses\GetCodeSets\WDSResponseStatuses\WDSResponseStatus;
use SeanJA\StatsCanAPI\Responses\GetCodeSets\WDSResponseStatuses\WDSResponseStatuses;
use SeanJA\StatsCanAPI\Responses\GetCubeMetadata\CubeMetadata;
use SeanJA\StatsCanAPI\Responses\GetDataFromCubePidCoordinateAndLatestNPeriods\DataFromCubePidCoordinateAndLatestNPeriods;
use SeanJA\StatsCanAPI\Responses\GetDataFromVectorByReferencePeriodRange\DataFromVectorByReferencePeriodRange;
use SeanJA\StatsCanAPI\Responses\GetDataFromVectorsAndLatestNPeriods\DataFromVectorsAndLatestNPeriods;
use SeanJA\StatsCanAPI\Responses\GetFullTableDownloadCSV\FullTableDownloadCSV;
use SeanJA\StatsCanAPI\Responses\GetFullTableDownloadSDMX\FullTableDownloadSDMX;
use SeanJA\StatsCanAPI\Responses\GetSeriesInfoFromCubePidCoordinate\SeriesInfoFromCubePidCoordinate;
use SeanJA\StatsCanAPI\Responses\GetSeriesInfoFromVector\SeriesInfoFromVector;
use SeanJA\StatsCanAPI\ValueObjects\Dimensions\Dimension;
use SeanJA\StatsCanAPI\ValueObjects\Dimensions\Dimensions;
use SeanJA\StatsCanAPI\ValueObjects\Dimensions\Member;
use SeanJA\StatsCanAPI\ValueObjects\VectorDataPoints\VectorDataPoint;
use SeanJA\StatsCanAPI\ValueObjects\VectorDataPoints\VectorDataPoints;
use Tests\SeanJA\StatsCanAPI\TestCase;

class DeserializerTest extends TestCase
{
    private function loadSample(string $name): array
    {
        return json_decode(
            file_get_contents(__DIR__ . '/../samples/' . $name),
            true,
            512,
            JSON_THROW_ON_ERROR
        );
    }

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

    public function testCubeMetadataFieldsAreDeserialized()
    {
        $metadata = CubeMetadata::fromResponse($this->loadSample('getCubeMetadata.json'));

        $this->assertSame(0, $metadata->responseStatusCode);
        $this->assertSame(33100302, $metadata->productId->value);
        $this->assertNull($metadata->cansimId);
        $this->assertStringStartsWith('Training or development activities', $metadata->cubeTitleEn);
        $this->assertNotEmpty($metadata->cubeTitleFr);
        $this->assertSame('2019-01-01', $metadata->cubeStartDate->format('Y-m-d'));
        $this->assertSame('2022-01-01', $metadata->cubeEndDate->format('Y-m-d'));
        $this->assertSame('2024-04-30 08:30', $metadata->releaseTime->format('Y-m-d H:i'));
        $this->assertSame(18, $metadata->frequencyCode);
        $this->assertSame(9700, $metadata->nbSeriesCube);
        $this->assertSame(15780, $metadata->nbDatapointsCube);
        $this->assertSame(2, $metadata->archiveStatusCode);
        $this->assertSame(['33', '1405'], $metadata->subjectCode);
        $this->assertSame(['5171'], $metadata->surveyCode);
        $this->assertCount(1, $metadata->dimension);
        $this->assertInstanceOf(Dimensions::class, $metadata->dimension);
        $this->assertSame(Dimension::class, $metadata->dimension->getType());
        $this->assertCount(2, $metadata->footnote);
        $this->assertIsArray($metadata->correctionFootnote);
        $this->assertSame([], $metadata->correction);
    }

    public function testCubeMetadataDeserializeHandlesMissingOptionalCollections()
    {
        $data = $this->loadSample('getCubeMetadata.json')[0]['object'];
        unset(
            $data['subjectCode'],
            $data['surveyCode'],
            $data['footnote'],
            $data['correctionFootnote'],
            $data['correction'],
            $data['dimension']
        );

        $metadata = CubeMetadata::deserialize($data);

        $this->assertSame([], $metadata->subjectCode);
        $this->assertSame([], $metadata->surveyCode);
        $this->assertSame([], $metadata->footnote);
        $this->assertSame([], $metadata->correctionFootnote);
        $this->assertSame([], $metadata->correction);
        $this->assertCount(0, $metadata->dimension);
    }

    public function testDimensionAndMemberFieldsAreDeserialized()
    {
        $dimension = Dimension::deserialize([
            'dimensionNameEn' => 'Geography',
            'dimensionNameFr' => 'Géographie',
            'dimensionPositionId' => 1,
            'hasUOM' => true,
            'extra' => 'ignored',
            'member' => [[
                'memberId' => 5,
                'parentMemberId' => null,
                'memberNameEn' => 'Canada',
                'memberNameFr' => 'Canada',
                'classificationCode' => '11124',
                'classificationTypeCode' => '1',
                'geoLevel' => 0,
                'vintage' => 2021,
                'terminated' => 0,
                'memberUomCode' => null,
                'extraMemberField' => 'ignored',
            ]],
        ]);

        $this->assertSame('Geography', $dimension->dimensionNameEn);
        $this->assertSame('Géographie', $dimension->dimensionNameFr);
        $this->assertSame(1, $dimension->dimensionPositionId);
        $this->assertTrue($dimension->hasUom);
        $this->assertCount(1, $dimension->member);
        $this->assertInstanceOf(Member::class, $dimension->member[0]);
        $this->assertSame(5, $dimension->member[0]->memberId);
        $this->assertNull($dimension->member[0]->parentMemberId);
        $this->assertSame('Canada', $dimension->member[0]->memberNameEn);
        $this->assertSame('11124', $dimension->member[0]->classificationCode);
        $this->assertSame('1', $dimension->member[0]->classificationTypeCode);
        $this->assertSame('0', $dimension->member[0]->geoLevel);
        $this->assertSame('2021', $dimension->member[0]->vintage);
        $this->assertSame(0, $dimension->member[0]->terminated);
        $this->assertNull($dimension->member[0]->memberUomCode);
    }

    public function testDimensionWithoutMembersUsesNullMember()
    {
        $dimension = Dimension::deserialize([
            'dimensionNameEn' => 'Geography',
            'dimensionNameFr' => 'Géographie',
            'dimensionPositionId' => 1,
            'hasUom' => false,
        ]);

        $this->assertFalse($dimension->hasUom);
        $this->assertNull($dimension->member);
    }

    public function testMemberDeserializeCastsNullableFields()
    {
        $member = Member::deserialize([
            'memberId' => '7',
            'parentMemberId' => 3,
            'memberNameEn' => 'Name',
            'memberNameFr' => 'Nom',
            'classificationCode' => 'code',
            'classificationTypeCode' => 'type',
            'geoLevel' => 'province',
            'vintage' => '2020',
            'terminated' => 1,
            'memberUomCode' => 42,
            'unknown' => 'ignored',
        ]);

        $this->assertSame(7, $member->memberId);
        $this->assertSame(3, $member->parentMemberId);
        $this->assertSame('province', $member->geoLevel);
        $this->assertSame('2020', $member->vintage);
        $this->assertSame(1, $member->terminated);
        $this->assertSame(42, $member->memberUomCode);
    }

    public function testDimensionsCollectionDeserialize()
    {
        $dimensions = Dimensions::deserialize([[
            'dimensionNameEn' => 'Geography',
            'dimensionNameFr' => 'Géographie',
            'dimensionPositionId' => 1,
            'hasUom' => false,
        ]]);

        $this->assertCount(1, $dimensions);
        $this->assertSame(Dimension::class, $dimensions->getType());
        $this->assertInstanceOf(Dimension::class, $dimensions[0]);
    }

    public function testVectorDataPointFieldsAreDeserialized()
    {
        $data = DataFromCubePidCoordinateAndLatestNPeriods::fromResponse(
            $this->loadSample('getDataFromCubePidCoordAndLatestNPeriods.json')
        );

        $this->assertSame(0, $data->responseStatusCode);
        $this->assertSame(35100003, $data->productId->value);
        $this->assertSame('1.12.0.0.0.0.0.0.0.0', $data->coordinate->getValue());
        $this->assertSame(32164132, $data->vectorId);
        $this->assertInstanceOf(VectorDataPoints::class, $data->vectorDataPoints);
        $this->assertSame(VectorDataPoint::class, $data->vectorDataPoints->getType());
        $this->assertCount(3, $data->vectorDataPoints);

        $point = $data->vectorDataPoints[0];
        $this->assertSame('2020-01-01', $point->refPer->format('Y-m-d'));
        $this->assertSame('2021-01-01', $point->refPer2?->format('Y-m-d'));
        $this->assertSame('2020-01-01', $point->refPerRaw->format('Y-m-d'));
        $this->assertSame('2021-01-01', $point->refPerRaw2?->format('Y-m-d'));
        $this->assertSame('33.65', $point->value);
        $this->assertSame(2, $point->decimals);
        $this->assertSame(0, $point->scalarFactorCode);
        $this->assertSame(0, $point->symbolCode);
        $this->assertSame(0, $point->statusCode);
        $this->assertSame(0, $point->securityLevelCode);
        $this->assertSame('2023-02-23 08:30', $point->releaseTime->format('Y-m-d H:i'));
        $this->assertSame(12, $point->frequencyCode);
    }

    public function testVectorDataPointHandlesEmptySecondFields()
    {
        $response = $this->loadSample('getChangedSeriesDataFromCubePidCoord.json');
        $data = SeriesDataFromCubePidCoordinate::fromResponse($response);

        $point = $data->vectorDataPoints[0];
        $this->assertNull($point->refPer2);
        $this->assertNull($point->refPerRaw2);
        $this->assertNull($point->value);
    }

    public function testVectorDataPointCastsIntegerAndStringValuesToString()
    {
        $base = json_decode(
            file_get_contents(__DIR__ . '/../samples/getDataFromCubePidCoordAndLatestNPeriods.json'),
            true
        );
        $base[0]['object']['vectorDataPoint'][0]['value'] = 0;
        $point = DataFromCubePidCoordinateAndLatestNPeriods::fromResponse($base)->vectorDataPoints[0];
        $this->assertSame('0', $point->value);

        $base[0]['object']['vectorDataPoint'][0]['value'] = '12.5';
        $point = DataFromCubePidCoordinateAndLatestNPeriods::fromResponse($base)->vectorDataPoints[0];
        $this->assertSame('12.5', $point->value);
    }

    public function testSeriesDataSubclassesDeserialize()
    {
        $data = DataFromVectorsAndLatestNPeriods::fromResponse(
            $this->loadSample('getDataFromVectorsAndLatestNPeriods.json')
        );
        $this->assertSame(32164132, $data->vectorId);
        $this->assertCount(3, $data->vectorDataPoints);
        $this->assertSame('33.65', $data->vectorDataPoints[0]->value);

        $data = DataFromVectorByReferencePeriodRange::fromResponse(
            $this->loadSample('getDataFromVectorByReferencePeriodRange.json')
        );
        $this->assertSame(32164132, $data->vectorId);
        $this->assertCount(2, $data->vectorDataPoints);
        $this->assertSame('48.72', $data->vectorDataPoints[0]->value);

        $data = SeriesDataFromCubePidCoordinate::fromResponse(
            $this->loadSample('getChangedSeriesDataFromCubePidCoord.json')
        );
        $this->assertSame(80691319, $data->vectorId);
        $this->assertNull($data->vectorDataPoints[0]->value);

        $data = SeriesDataFromVector::fromResponse(
            $this->loadSample('getChangedSeriesDataFromVector.json')
        );
        $this->assertSame(10100145, $data->productId->value);
        $this->assertSame(80691319, $data->vectorId);
        $this->assertSame(2, $data->vectorDataPoints[0]->frequencyCode);
    }

    public function testSeriesDataHandlesMissingVectorDataPoints()
    {
        $response = $this->loadSample('getDataFromCubePidCoordAndLatestNPeriods.json');
        unset($response[0]['object']['vectorDataPoint']);

        $data = DataFromCubePidCoordinateAndLatestNPeriods::fromResponse($response);

        $this->assertCount(0, $data->vectorDataPoints);
    }

    public function testVectorDataPointsCollectionDeserialize()
    {
        $points = VectorDataPoints::deserialize([
            [
                'refPer' => '2020-01-01',
                'refPer2' => null,
                'refPerRaw' => '2020-01-01',
                'refPerRaw2' => null,
                'value' => 1.5,
                'decimals' => 1,
                'scalarFactorCode' => 0,
                'symbolCode' => 0,
                'statusCode' => 0,
                'securityLevelCode' => 0,
                'releaseTime' => '2023-02-23T08:30',
                'frequencyCode' => 12,
            ],
        ]);

        $this->assertCount(1, $points);
        $this->assertSame(VectorDataPoint::class, $points->getType());
        $this->assertSame('1.5', $points[0]->value);
    }

    public function testSeriesInfoFieldsAreDeserialized()
    {
        $fromVector = SeriesInfoFromVector::fromResponse(
            $this->loadSample('getSeriesInfoFromVector.json')
        );
        $fromCoordinate = SeriesInfoFromCubePidCoordinate::fromResponse(
            $this->loadSample('getSeriesInfoFromCubePidCoord.json')
        );

        foreach ([$fromVector, $fromCoordinate] as $info) {
            $this->assertSame(0, $info->responseStatusCode);
            $this->assertSame(35100003, $info->productId->value);
            $this->assertSame('1.12.0.0.0.0.0.0.0.0', $info->coordinate->getValue());
            $this->assertSame(32164132, $info->vectorId);
            $this->assertSame(12, $info->frequencyCode);
            $this->assertSame(0, $info->scalarFactorCode);
            $this->assertSame(2, $info->decimals);
            $this->assertSame(0, $info->terminated);
            $this->assertStringContainsString('Newfoundland and Labrador', $info->seriesTitleEn);
            $this->assertStringContainsString('Terre-Neuve-et-Labrador', $info->seriesTitleFr);
            $this->assertSame(257, $info->memberUomCode);
        }
    }

    public function testSeriesInfoHandlesMissingTitlesAndNullNumericFields()
    {
        $response = $this->loadSample('getSeriesInfoFromVector.json');
        unset(
            $response[0]['object']['SeriesTitleEn'],
            $response[0]['object']['SeriesTitleFr']
        );
        $response[0]['object']['frequencyCode'] = null;
        $response[0]['object']['scalarFactorCode'] = null;
        $response[0]['object']['decimals'] = null;
        $response[0]['object']['terminated'] = null;
        $response[0]['object']['memberUomCode'] = null;

        $info = SeriesInfoFromVector::fromResponse($response);

        $this->assertNull($info->seriesTitleEn);
        $this->assertNull($info->seriesTitleFr);
        $this->assertNull($info->frequencyCode);
        $this->assertNull($info->scalarFactorCode);
        $this->assertNull($info->decimals);
        $this->assertNull($info->terminated);
        $this->assertNull($info->memberUomCode);
    }

    public function testAllCubesListDeserializesCubes()
    {
        $cubes = AllCubesList::fromResponse($this->loadSample('getAllCubesList.json'));

        $this->assertCount(3, $cubes);
        $this->assertSame(Cube::class, $cubes->getType());
        $cube = $cubes[0];
        $this->assertInstanceOf(Cube::class, $cube);
        $this->assertSame(10100001, $cube->productId->value);
        $this->assertSame('183-0021', $cube->cansimId);
        $this->assertStringStartsWith('Federal public sector employment', $cube->cubeTitleEn);
        $this->assertNotEmpty($cube->cubeTitleFr);
        $this->assertSame('1999-01-01', $cube->cubeStartDate->format('Y-m-d'));
        $this->assertSame('2011-01-01', $cube->cubeEndDate->format('Y-m-d'));
        $this->assertSame('2012-08-01 12:30', $cube->releaseTime->format('Y-m-d H:i'));
        $this->assertTrue($cube->archived);
        $this->assertSame(['10'], $cube->subjectCode);
        $this->assertSame(['1713'], $cube->surveyCode);
        $this->assertSame(12, $cube->frequencyCode);
        $this->assertSame([], $cube->corrections);
        $this->assertInstanceOf(Dimensions::class, $cube->dimensions);
        $this->assertCount(2, $cube->dimensions);
        $this->assertSame('Geography', $cube->dimensions[0]->dimensionNameEn);
        $this->assertNull($cube->dimensions[0]->member);
    }

    public function testAllCubesListLiteHasNullDimensions()
    {
        $cubes = AllCubesListLite::fromResponse($this->loadSample('getAllCubesListLite.json'));

        $this->assertCount(4, $cubes);
        $this->assertSame(Cube::class, $cubes->getType());
        $this->assertSame(10100001, $cubes[0]->productId->value);
        $this->assertTrue($cubes[0]->archived);
        $this->assertNull($cubes[0]->dimensions);
    }

    public function testCubeDeserializeHandlesArchivedVariantsAndUnknownFields()
    {
        $base = $this->loadSample('getAllCubesList.json')[0];
        $base['unknownField'] = 'ignored';
        $base['archived'] = 1;
        $this->assertTrue(Cube::deserialize($base)->archived);

        $base['archived'] = true;
        $this->assertTrue(Cube::deserialize($base)->archived);

        $base['archived'] = '2';
        $this->assertFalse(Cube::deserialize($base)->archived);

        unset($base['dimensions']);
        $base['cansimId'] = null;
        $cube = Cube::deserialize($base);
        $this->assertNull($cube->dimensions);
        $this->assertNull($cube->cansimId);
    }

    public function testChangedCubeListAndChangedCubeDeserialize()
    {
        $list = ChangedCubeList::fromResponse($this->loadSample('getChangedCubeList.json'));

        $this->assertCount(4, $list);
        $this->assertSame(ChangedCube::class, $list->getType());
        $this->assertInstanceOf(ChangedCube::class, $list[0]);
        $this->assertSame(0, $list[0]->responseStatusCode);
        $this->assertSame(33100302, $list[0]->productId->value);
        $this->assertSame('2024-04-30 08:30', $list[0]->releaseTime->format('Y-m-d H:i'));

        $cube = ChangedCube::deserialize([
            'responseStatusCode' => '0',
            'productId' => '33100301',
            'releaseTime' => '2024-04-30T08:30',
            'extra' => 'ignored',
        ]);
        $this->assertSame(33100301, $cube->productId->value);
    }

    public function testBulkVectorDataByRangeDeserializesAllEntries()
    {
        $bulk = BulkVectorDataByRange::fromResponse(
            $this->loadSample('getBulkVectorDataByRange.json')
        );

        $this->assertCount(2, $bulk);
        $this->assertSame(VectorDataByRange::class, $bulk->getType());
        $this->assertSame(1, $bulk[0]->vectorId);
        $this->assertCount(0, $bulk[0]->vectorDataPoints);
        $this->assertSame(74804, $bulk[1]->vectorId);
        $this->assertCount(2, $bulk[1]->vectorDataPoints);
        $this->assertSame('268800', $bulk[1]->vectorDataPoints[0]->value);
    }

    public function testDownloadableFilesDeserializeUris()
    {
        $csv = FullTableDownloadCSV::fromResponse($this->loadSample('getFullTableDownloadCSV.json'));
        $sdmx = FullTableDownloadSDMX::fromResponse($this->loadSample('getFullTableDownloadSDMX.json'));

        $this->assertSame(
            'https://www150.statcan.gc.ca/n1/tbl/csv/33100302-eng.zip',
            $csv->uri
        );
        $this->assertSame(
            'https://www150.statcan.gc.ca/n1/tbl/sdmx/14100287-SDMX.zip',
            $sdmx->uri
        );
    }

    public function testCodeSetsDeserializesAllCollectionsAndModels()
    {
        $codeSets = CodeSets::fromResponse($this->loadSample('getCodeSets.json'));

        $this->assertInstanceOf(Scalars::class, $codeSets->scalars);
        $this->assertSame(Scalar::class, $codeSets->scalars->getType());
        $this->assertCount(10, $codeSets->scalars);
        $scalar = $codeSets->scalars[0];
        $this->assertSame(0, $scalar->scalarFactorCode);
        $this->assertSame('units', $scalar->scalarFactorDescEn);
        $this->assertSame('unités', $scalar->scalarFactorDescFr);

        $this->assertInstanceOf(Frequencies::class, $codeSets->frequencies);
        $this->assertSame(Frequency::class, $codeSets->frequencies->getType());
        $this->assertCount(17, $codeSets->frequencies);
        $frequency = $codeSets->frequencies[0];
        $this->assertSame(1, $frequency->frequencyCode);
        $this->assertSame('Daily', $frequency->frequencyDescEn);
        $this->assertSame('Quotidienne', $frequency->frequencyDescFr);

        $this->assertInstanceOf(Symbols::class, $codeSets->symbols);
        $this->assertSame(Symbol::class, $codeSets->symbols->getType());
        $this->assertCount(3, $codeSets->symbols);
        $symbol = $codeSets->symbols[0];
        $this->assertSame(0, $symbol->symbolCode);
        $this->assertNull($symbol->symbolRepresentationEn);
        $this->assertNull($symbol->symbolRepresentationFr);
        $this->assertSame('none', $symbol->symbolDescEn);
        $this->assertSame('aucun', $symbol->symbolDescFr);

        $this->assertInstanceOf(Statuses::class, $codeSets->statuses);
        $this->assertSame(Status::class, $codeSets->statuses->getType());
        $this->assertCount(11, $codeSets->statuses);
        $status = $codeSets->statuses[0];
        $this->assertSame(0, $status->statusCode);
        $this->assertNull($status->statusRepresentationEn);
        $this->assertNull($status->statusRepresentationFr);
        $this->assertSame('normal', $status->statusDescEn);
        $this->assertSame('normal', $status->statusDescFr);

        $this->assertInstanceOf(UOMS::class, $codeSets->uoms);
        $this->assertSame(UOM::class, $codeSets->uoms->getType());
        $this->assertCount(453, $codeSets->uoms);
        $uom = $codeSets->uoms[0];
        $this->assertSame(0, $uom->memberUomCode);
        $this->assertNull($uom->memberUomEn);
        $this->assertNull($uom->memberUomFr);

        $this->assertInstanceOf(Surveys::class, $codeSets->surveys);
        $this->assertSame(Survey::class, $codeSets->surveys->getType());
        $this->assertCount(865, $codeSets->surveys);
        $survey = $codeSets->surveys[0];
        $this->assertSame(1105, $survey->surveyCode);
        $this->assertSame('Business Register', $survey->surveyEn);
        $this->assertSame('Registre des entreprises', $survey->surveyFr);

        $this->assertInstanceOf(Subjects::class, $codeSets->subjects);
        $this->assertSame(Subject::class, $codeSets->subjects->getType());
        $this->assertCount(616, $codeSets->subjects);
        $subject = $codeSets->subjects[0];
        $this->assertSame(10, $subject->subjectCode);
        $this->assertSame('Government', $subject->subjectEn);
        $this->assertSame('Gouvernement', $subject->subjectFr);

        $this->assertInstanceOf(ClassificationTypes::class, $codeSets->classificationTypes);
        $this->assertSame(ClassificationType::class, $codeSets->classificationTypes->getType());
        $this->assertCount(81, $codeSets->classificationTypes);
        $classification = $codeSets->classificationTypes[0];
        $this->assertSame(1, $classification->classificationTypeCode);
        $this->assertSame('Geography', $classification->classificationTypeEn);
        $this->assertSame('Géographie', $classification->classificationTypeFr);

        $this->assertInstanceOf(SecurityLevels::class, $codeSets->securityLevels);
        $this->assertSame(SecurityLevel::class, $codeSets->securityLevels->getType());
        $this->assertCount(2, $codeSets->securityLevels);
        $security = $codeSets->securityLevels[0];
        $this->assertSame(0, $security->securityLevelCode);
        $this->assertNull($security->securityLevelRepresentationEn);
        $this->assertNull($security->securityLevelRepresentationFr);
        $this->assertSame('public', $security->securityLevelDescEn);
        $this->assertSame('public', $security->securityLevelDescFr);

        $this->assertInstanceOf(Terminateds::class, $codeSets->terminateds);
        $this->assertSame(Terminated::class, $codeSets->terminateds->getType());
        $this->assertCount(2, $codeSets->terminateds);
        $terminated = $codeSets->terminateds[0];
        $this->assertSame(0, $terminated->codeId);
        $this->assertSame('active', $terminated->codeTextEn);
        $this->assertSame('actif', $terminated->codeTextFr);
        $this->assertNull($terminated->displayCodeEn);
        $this->assertNull($terminated->displayCodeFr);

        $this->assertInstanceOf(WDSResponseStatuses::class, $codeSets->wdsResponseStatuses);
        $this->assertSame(WDSResponseStatus::class, $codeSets->wdsResponseStatuses->getType());
        $this->assertCount(9, $codeSets->wdsResponseStatuses);
        $wds = $codeSets->wdsResponseStatuses[0];
        $this->assertSame(0, $wds->codeId);
        $this->assertSame('Success', $wds->codeTextEn);
        $this->assertSame('Succès', $wds->codeTextFr);
    }

    public function testCodeSetsDeserializeHandlesMissingCollections()
    {
        $codeSets = CodeSets::deserialize([]);

        $this->assertCount(0, $codeSets->scalars);
        $this->assertCount(0, $codeSets->frequencies);
        $this->assertCount(0, $codeSets->symbols);
        $this->assertCount(0, $codeSets->statuses);
        $this->assertCount(0, $codeSets->uoms);
        $this->assertCount(0, $codeSets->surveys);
        $this->assertCount(0, $codeSets->subjects);
        $this->assertCount(0, $codeSets->classificationTypes);
        $this->assertCount(0, $codeSets->securityLevels);
        $this->assertCount(0, $codeSets->terminateds);
        $this->assertCount(0, $codeSets->wdsResponseStatuses);
    }

    public function testCodeSetModelsHandleNullableAndStringFields()
    {
        $symbol = Symbol::deserialize([
            'symbolCode' => '1',
            'symbolRepresentationEn' => 'p',
            'symbolRepresentationFr' => 'p',
            'symbolDescEn' => 'preliminary',
            'symbolDescFr' => 'provisoire',
            'extra' => 'ignored',
        ]);
        $this->assertSame(1, $symbol->symbolCode);
        $this->assertSame('p', $symbol->symbolRepresentationEn);
        $this->assertSame('p', $symbol->symbolRepresentationFr);

        $status = Status::deserialize([
            'statusCode' => '1',
            'statusRepresentationEn' => 'e',
            'statusRepresentationFr' => 'f',
            'statusDescEn' => 'revised',
            'statusDescFr' => 'révisé',
        ]);
        $this->assertSame(1, $status->statusCode);
        $this->assertSame('e', $status->statusRepresentationEn);
        $this->assertSame('f', $status->statusRepresentationFr);

        $security = SecurityLevel::deserialize([
            'securityLevelCode' => '1',
            'securityLevelRepresentationEn' => 'e',
            'securityLevelRepresentationFr' => 'f',
            'securityLevelDescEn' => 'restricted',
            'securityLevelDescFr' => 'restreint',
        ]);
        $this->assertSame(1, $security->securityLevelCode);
        $this->assertSame('e', $security->securityLevelRepresentationEn);
        $this->assertSame('f', $security->securityLevelRepresentationFr);

        $terminated = Terminated::deserialize([
            'codeId' => '1',
            'codeTextEn' => 'terminated',
            'codeTextFr' => 'terminé',
            'displayCodeEn' => 't',
            'displayCodeFr' => 't',
        ]);
        $this->assertSame(1, $terminated->codeId);
        $this->assertSame('t', $terminated->displayCodeEn);
        $this->assertSame('t', $terminated->displayCodeFr);

        $uom = UOM::deserialize([
            'memberUomCode' => '2',
            'memberUomEn' => 'kilograms',
            'memberUomFr' => 'kilogrammes',
        ]);
        $this->assertSame(2, $uom->memberUomCode);
        $this->assertSame('kilograms', $uom->memberUomEn);
        $this->assertSame('kilogrammes', $uom->memberUomFr);
    }
}
