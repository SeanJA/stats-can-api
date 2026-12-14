<?php

declare(strict_types=1);

namespace SeanJA\StatsCanAPI\Responses\GetCubeMetadata;

use DateTimeImmutable;
use SeanJA\StatsCanAPI\Interfaces\Deserializable;
use SeanJA\StatsCanAPI\Responses\ResponseInterface;
use SeanJA\StatsCanAPI\Support\ArrayDeserializer;
use SeanJA\StatsCanAPI\ValueObjects\Dimensions\Dimensions;
use SeanJA\StatsCanAPI\ValueObjects\ProductId;

class CubeMetadata implements ResponseInterface, Deserializable
{
    public function __construct(
        public readonly int               $responseStatusCode,
        public readonly ProductId         $productId,
        public readonly string|int|null   $cansimId,
        public readonly string            $cubeTitleEn,
        public readonly string            $cubeTitleFr,
        public readonly DateTimeImmutable $cubeStartDate,
        public readonly DateTimeImmutable $cubeEndDate,
        public readonly int               $frequencyCode,
        public readonly int               $nbSeriesCube,
        public readonly int               $nbDatapointsCube,
        public readonly DateTimeImmutable $releaseTime,
        public readonly int               $archiveStatusCode,
        public readonly string            $archiveStatusEn,
        public readonly string            $archiveStatusFr,
        public readonly array             $subjectCode,
        public readonly array             $surveyCode,
        public readonly Dimensions        $dimension,
        public readonly array             $footnote,
        public readonly array             $correctionFootnote,
        public readonly array             $correction,
    )
    {
    }

    #[\Override] public static function fromResponse(array $response): static
    {
        return static::deserialize($response[0]['object']);
    }

    #[\Override] public static function deserialize(array $data): static
    {
        $data['responseStatusCode'] = (int)$data['responseStatusCode'];
        $data['productId'] = new ProductId((int)$data['productId']);
        $data['cubeStartDate'] = new DateTimeImmutable((string)$data['cubeStartDate']);
        $data['cubeEndDate'] = new DateTimeImmutable((string)$data['cubeEndDate']);
        $data['releaseTime'] = new DateTimeImmutable((string)$data['releaseTime']);
        $data['frequencyCode'] = (int)$data['frequencyCode'];
        $data['nbSeriesCube'] = (int)$data['nbSeriesCube'];
        $data['nbDatapointsCube'] = (int)$data['nbDatapointsCube'];
        $data['archiveStatusCode'] = (int)$data['archiveStatusCode'];
        $data['subjectCode'] = (array)($data['subjectCode'] ?? []);
        $data['surveyCode'] = (array)($data['surveyCode'] ?? []);
        $data['footnote'] = (array)($data['footnote'] ?? []);
        $data['correctionFootnote'] = (array)($data['correctionFootnote'] ?? []);
        $data['correction'] = (array)($data['correction'] ?? []);
        $data['dimension'] = Dimensions::deserialize($data['dimension'] ?? []);

        return new static(...ArrayDeserializer::filterConstructorArgs(static::class, $data));
    }
}