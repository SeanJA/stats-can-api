<?php

declare(strict_types=1);

namespace SeanJA\StatsCanAPI\Responses\GetCodeSets\UOMS;

use SeanJA\StatsCanAPI\Interfaces\Deserializable;
use SeanJA\StatsCanAPI\Support\ArrayDeserializer;

class UOM implements Deserializable
{
    public function __construct(
        public readonly int         $memberUomCode,
        public readonly string|null $memberUomEn,
        public readonly string|null $memberUomFr
    )
    {
    }

    #[\Override] public static function deserialize(array $data): static
    {
        $data['memberUomCode'] = (int)$data['memberUomCode'];
        $data['memberUomEn'] = isset($data['memberUomEn']) ? (string)$data['memberUomEn'] : null;
        $data['memberUomFr'] = isset($data['memberUomFr']) ? (string)$data['memberUomFr'] : null;
        return new static(...ArrayDeserializer::filterConstructorArgs(static::class, $data));
    }
}