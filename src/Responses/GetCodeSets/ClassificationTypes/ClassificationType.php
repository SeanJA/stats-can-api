<?php

declare(strict_types=1);

namespace SeanJA\StatsCanAPI\Responses\GetCodeSets\ClassificationTypes;

use SeanJA\StatsCanAPI\Interfaces\Deserializable;
use SeanJA\StatsCanAPI\Support\ArrayDeserializer;

class ClassificationType implements Deserializable
{
    public function __construct(
        public readonly int    $classificationTypeCode,
        public readonly string $classificationTypeEn,
        public readonly string $classificationTypeFr
    )
    {
    }

    #[\Override] public static function deserialize(array $data): static
    {
        $data['classificationTypeCode'] = (int)$data['classificationTypeCode'];
        $data['classificationTypeEn'] = (string)$data['classificationTypeEn'];
        $data['classificationTypeFr'] = (string)$data['classificationTypeFr'];
        return new static(...ArrayDeserializer::filterConstructorArgs(static::class, $data));
    }
}