<?php

declare(strict_types=1);

namespace SeanJA\StatsCanAPI\Responses\GetCodeSets\Frequencies;

use SeanJA\StatsCanAPI\Interfaces\Deserializable;
use SeanJA\StatsCanAPI\Support\ArrayDeserializer;

class Frequency implements Deserializable
{
    public function __construct(
        public readonly int    $frequencyCode,
        public readonly string $frequencyDescEn,
        public readonly string $frequencyDescFr,
    )
    {
    }

    #[\Override] public static function deserialize(array $data): static
    {
        $data['frequencyCode'] = (int)$data['frequencyCode'];
        $data['frequencyDescEn'] = (string)$data['frequencyDescEn'];
        $data['frequencyDescFr'] = (string)$data['frequencyDescFr'];
        return new static(...ArrayDeserializer::filterConstructorArgs(static::class, $data));
    }
}