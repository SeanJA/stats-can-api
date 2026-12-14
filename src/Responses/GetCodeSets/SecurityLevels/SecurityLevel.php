<?php

declare(strict_types=1);

namespace SeanJA\StatsCanAPI\Responses\GetCodeSets\SecurityLevels;

use SeanJA\StatsCanAPI\Interfaces\Deserializable;
use SeanJA\StatsCanAPI\Support\ArrayDeserializer;

class SecurityLevel implements Deserializable
{
    public function __construct(
        public readonly int         $securityLevelCode,
        public readonly string|null $securityLevelRepresentationEn,
        public readonly string|null $securityLevelRepresentationFr,
        public readonly string      $securityLevelDescEn,
        public readonly string      $securityLevelDescFr,

    )
    {
    }

    #[\Override] public static function deserialize(array $data): static
    {
        $data['securityLevelCode'] = (int)$data['securityLevelCode'];
        $data['securityLevelRepresentationEn'] = isset($data['securityLevelRepresentationEn']) ? (string)$data['securityLevelRepresentationEn'] : null;
        $data['securityLevelRepresentationFr'] = isset($data['securityLevelRepresentationFr']) ? (string)$data['securityLevelRepresentationFr'] : null;
        $data['securityLevelDescEn'] = (string)$data['securityLevelDescEn'];
        $data['securityLevelDescFr'] = (string)$data['securityLevelDescFr'];
        return new static(...ArrayDeserializer::filterConstructorArgs(static::class, $data));
    }
}