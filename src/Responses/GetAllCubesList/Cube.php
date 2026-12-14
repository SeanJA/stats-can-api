<?php

declare(strict_types=1);

namespace SeanJA\StatsCanAPI\Responses\GetAllCubesList;

use DateTimeImmutable;

use SeanJA\StatsCanAPI\ValueObjects\Dimensions\Dimensions;
use SeanJA\StatsCanAPI\ValueObjects\ProductId;

class Cube
{

    public function __construct(
        public readonly ProductId         $productId,
        public readonly string|null       $cansimId,
        public readonly string            $cubeTitleEn,
        public readonly string            $cubeTitleFr,
        public readonly DateTimeImmutable $cubeStartDate,
        public readonly DateTimeImmutable $cubeEndDate,
        public readonly DateTimeImmutable $releaseTime,
        public readonly bool              $archived,
        public readonly array             $subjectCode,
        public readonly array             $surveyCode,
        public readonly int               $frequencyCode,
        public readonly array             $corrections,
        public readonly Dimensions|null   $dimensions
    )
    {
    }

    /**
     * @param array $data
     * @return self
     * @throws \Exception
     */
    public static function deserialize(array $data): self
    {
        return new self(
            new ProductId((int)$data['productId']),
            $data['cansimId'] !== null ? (string)$data['cansimId'] : null,
            (string)$data['cubeTitleEn'],
            (string)$data['cubeTitleFr'],
            new DateTimeImmutable((string)$data['cubeStartDate']),
            new DateTimeImmutable((string)$data['cubeEndDate']),
            new DateTimeImmutable((string)$data['releaseTime']),
            $data['archived'] === "1" || $data['archived'] === 1 || $data['archived'] === true,
            (array)($data['subjectCode'] ?? []),
            (array)($data['surveyCode'] ?? []),
            (int)$data['frequencyCode'],
            (array)($data['corrections'] ?? []),
            isset($data['dimensions']) ? Dimensions::deserialize($data['dimensions']) : null
        );
    }
}