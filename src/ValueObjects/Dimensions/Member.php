<?php

declare(strict_types=1);

namespace SeanJA\StatsCanAPI\ValueObjects\Dimensions;

use SeanJA\StatsCanAPI\Interfaces\Deserializable;
use SeanJA\StatsCanAPI\Support\ArrayDeserializer;

class Member implements Deserializable
{
    public function __construct(
        public readonly int         $memberId,
        public readonly int|null    $parentMemberId,
        public readonly string      $memberNameEn,
        public readonly string      $memberNameFr,
        public readonly string|null $classificationCode,
        public readonly string|null $classificationTypeCode,
        public readonly string|null $geoLevel,
        public readonly string|null $vintage,
        public readonly int         $terminated,
        public readonly int|null    $memberUomCode,
    )
    {
    }

    #[\Override] public static function deserialize(array $data): static
    {
        $data['memberId'] = (int)$data['memberId'];
        $data['parentMemberId'] = isset($data['parentMemberId']) ? (int)$data['parentMemberId'] : null;
        $data['memberNameEn'] = (string)$data['memberNameEn'];
        $data['memberNameFr'] = (string)$data['memberNameFr'];
        foreach (['classificationCode', 'classificationTypeCode', 'geoLevel', 'vintage'] as $field) {
            $data[$field] = isset($data[$field]) ? (string)$data[$field] : null;
        }
        $data['terminated'] = (int)($data['terminated'] ?? 0);
        $data['memberUomCode'] = isset($data['memberUomCode']) ? (int)$data['memberUomCode'] : null;
        return new static(...ArrayDeserializer::filterConstructorArgs(static::class, $data));
    }
}