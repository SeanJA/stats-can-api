<?php

declare(strict_types=1);

namespace SeanJA\StatsCanAPI\Responses\GetCodeSets\Symbols;

use SeanJA\StatsCanAPI\Interfaces\Deserializable;
use SeanJA\StatsCanAPI\Support\ArrayDeserializer;

class Symbol implements Deserializable
{
    public function __construct(
        public readonly int         $symbolCode,
        public readonly string|null $symbolRepresentationEn,
        public readonly string|null $symbolRepresentationFr,
        public readonly string      $symbolDescEn,
        public readonly string      $symbolDescFr
    )
    {
    }

    #[\Override] public static function deserialize(array $data): static
    {
        $data['symbolCode'] = (int)$data['symbolCode'];
        $data['symbolRepresentationEn'] = isset($data['symbolRepresentationEn']) ? (string)$data['symbolRepresentationEn'] : null;
        $data['symbolRepresentationFr'] = isset($data['symbolRepresentationFr']) ? (string)$data['symbolRepresentationFr'] : null;
        $data['symbolDescEn'] = (string)$data['symbolDescEn'];
        $data['symbolDescFr'] = (string)$data['symbolDescFr'];
        return new static(...ArrayDeserializer::filterConstructorArgs(static::class, $data));
    }
}