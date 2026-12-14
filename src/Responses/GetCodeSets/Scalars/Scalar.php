<?php

declare(strict_types=1);

namespace SeanJA\StatsCanAPI\Responses\GetCodeSets\Scalars;

use SeanJA\StatsCanAPI\Interfaces\Deserializable;
use SeanJA\StatsCanAPI\Support\ArrayDeserializer;

class Scalar implements Deserializable
{
    public function __construct(
        public readonly int    $scalarFactorCode,
        public readonly string $scalarFactorDescEn,
        public readonly string $scalarFactorDescFr,
    )
    {
    }

    #[\Override] public static function deserialize(array $data): static
    {
        $data['scalarFactorCode'] = (int)$data['scalarFactorCode'];
        $data['scalarFactorDescEn'] = (string)$data['scalarFactorDescEn'];
        $data['scalarFactorDescFr'] = (string)$data['scalarFactorDescFr'];
        return new static(...ArrayDeserializer::filterConstructorArgs(static::class, $data));
    }
}