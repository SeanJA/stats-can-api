<?php

declare(strict_types=1);

namespace SeanJA\StatsCanAPI\ValueObjects\Dimensions;

use SeanJA\StatsCanAPI\Interfaces\Deserializable;
use SeanJA\StatsCanAPI\Support\ArrayDeserializer;

class Dimension implements Deserializable
{
    public function __construct(
        public readonly string     $dimensionNameEn,
        public readonly string     $dimensionNameFr,
        public readonly int        $dimensionPositionId,
        public readonly bool       $hasUom,
        public readonly array|null $member = null
    )
    {
    }

    #[\Override] public static function deserialize(array $data): static
    {
        if (array_key_exists('hasUOM', $data)) {
            $data['hasUom'] = (bool)$data['hasUOM'];
            unset($data['hasUOM']);
        }
        if (isset($data['hasUom'])) {
            $data['hasUom'] = (bool)$data['hasUom'];
        }
        $data['dimensionNameEn'] = (string)$data['dimensionNameEn'];
        $data['dimensionNameFr'] = (string)$data['dimensionNameFr'];
        $data['dimensionPositionId'] = (int)$data['dimensionPositionId'];
        if (isset($data['member'])) {
            $data['member'] = array_map(function (array $member) {
                return Member::deserialize($member);
            }, $data['member']);
        }
        return new static(
            ...ArrayDeserializer::filterConstructorArgs(static::class, $data)
        );
    }
}