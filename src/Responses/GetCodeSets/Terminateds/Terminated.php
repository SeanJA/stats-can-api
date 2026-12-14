<?php

declare(strict_types=1);

namespace SeanJA\StatsCanAPI\Responses\GetCodeSets\Terminateds;

use SeanJA\StatsCanAPI\Interfaces\Deserializable;
use SeanJA\StatsCanAPI\Support\ArrayDeserializer;

class Terminated implements Deserializable
{
    public function __construct(
        public readonly int         $codeId,
        public readonly string      $codeTextEn,
        public readonly string      $codeTextFr,
        public readonly string|null $displayCodeEn,
        public readonly string|null $displayCodeFr,

    )
    {
    }

    #[\Override] public static function deserialize(array $data): static
    {
        $data['codeId'] = (int)$data['codeId'];
        $data['codeTextEn'] = (string)$data['codeTextEn'];
        $data['codeTextFr'] = (string)$data['codeTextFr'];
        $data['displayCodeEn'] = isset($data['displayCodeEn']) ? (string)$data['displayCodeEn'] : null;
        $data['displayCodeFr'] = isset($data['displayCodeFr']) ? (string)$data['displayCodeFr'] : null;
        return new static(...ArrayDeserializer::filterConstructorArgs(static::class, $data));
    }
}