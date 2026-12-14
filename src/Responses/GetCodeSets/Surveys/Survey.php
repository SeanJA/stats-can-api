<?php

declare(strict_types=1);

namespace SeanJA\StatsCanAPI\Responses\GetCodeSets\Surveys;

use SeanJA\StatsCanAPI\Interfaces\Deserializable;
use SeanJA\StatsCanAPI\Support\ArrayDeserializer;

class Survey implements Deserializable
{
    public function __construct(
        public readonly int    $surveyCode,
        public readonly string $surveyEn,
        public readonly string $surveyFr
    )
    {
    }

    #[\Override] public static function deserialize(array $data): static
    {
        $data['surveyCode'] = (int)$data['surveyCode'];
        $data['surveyEn'] = (string)$data['surveyEn'];
        $data['surveyFr'] = (string)$data['surveyFr'];
        return new static(...ArrayDeserializer::filterConstructorArgs(static::class, $data));
    }
}