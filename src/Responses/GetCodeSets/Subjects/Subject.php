<?php

declare(strict_types=1);

namespace SeanJA\StatsCanAPI\Responses\GetCodeSets\Subjects;

use SeanJA\StatsCanAPI\Interfaces\Deserializable;
use SeanJA\StatsCanAPI\Support\ArrayDeserializer;

class Subject implements Deserializable
{
    public function __construct(
        public readonly int    $subjectCode,
        public readonly string $subjectEn,
        public readonly string $subjectFr
    )
    {
    }

    #[\Override] public static function deserialize(array $data): static
    {
        $data['subjectCode'] = (int)$data['subjectCode'];
        $data['subjectEn'] = (string)$data['subjectEn'];
        $data['subjectFr'] = (string)$data['subjectFr'];
        return new static(...ArrayDeserializer::filterConstructorArgs(static::class, $data));
    }
}