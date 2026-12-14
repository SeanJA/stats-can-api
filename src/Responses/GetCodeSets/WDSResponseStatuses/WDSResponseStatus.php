<?php

declare(strict_types=1);

namespace SeanJA\StatsCanAPI\Responses\GetCodeSets\WDSResponseStatuses;

use SeanJA\StatsCanAPI\Interfaces\Deserializable;
use SeanJA\StatsCanAPI\Support\ArrayDeserializer;

class WDSResponseStatus implements Deserializable
{
    public function __construct(
        public readonly int    $codeId,
        public readonly string $codeTextEn,
        public readonly string $codeTextFr
    )
    {
    }

    #[\Override] public static function deserialize(array $data): static
    {
        $data['codeId'] = (int)$data['codeId'];
        $data['codeTextEn'] = (string)$data['codeTextEn'];
        $data['codeTextFr'] = (string)$data['codeTextFr'];
        return new static(...ArrayDeserializer::filterConstructorArgs(static::class, $data));
    }
}