<?php

declare(strict_types=1);

namespace SeanJA\StatsCanAPI\ValueObjects\VectorDataPoints;

use SeanJA\StatsCanAPI\Interfaces\Deserializable;
use SeanJA\StatsCanAPI\Support\ArrayDeserializer;

class VectorDataPoint implements Deserializable
{
    public function __construct(
        public readonly \DateTimeImmutable      $refPer,
        public readonly \DateTimeImmutable|null $refPer2,
        public readonly \DateTimeImmutable      $refPerRaw,
        public readonly \DateTimeImmutable|null $refPerRaw2,
        public readonly string|null             $value,
        public readonly int                     $decimals,
        public readonly int                     $scalarFactorCode,
        public readonly int                     $symbolCode,
        public readonly int                     $statusCode,
        public readonly int                     $securityLevelCode,
        public readonly \DateTimeImmutable      $releaseTime,
        public readonly int                     $frequencyCode,
    )
    {
    }

    #[\Override] public static function deserialize(array $data): static
    {
        $data['refPer'] = new \DateTimeImmutable((string)$data['refPer']);
        $data['refPerRaw'] = new \DateTimeImmutable((string)$data['refPerRaw']);
        $data['refPer2'] = !empty($data['refPer2']) ? new \DateTimeImmutable((string)$data['refPer2']) : null;
        $data['refPerRaw2'] = !empty($data['refPerRaw2']) ? new \DateTimeImmutable((string)$data['refPerRaw2']) : null;
        $data['releaseTime'] = new \DateTimeImmutable((string)$data['releaseTime']);
        $data['value'] = isset($data['value']) ? (string)$data['value'] : null;

        return new static(...ArrayDeserializer::filterConstructorArgs(static::class, $data));
    }
}