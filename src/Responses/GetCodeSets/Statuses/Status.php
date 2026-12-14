<?php

declare(strict_types=1);

namespace SeanJA\StatsCanAPI\Responses\GetCodeSets\Statuses;

use SeanJA\StatsCanAPI\Interfaces\Deserializable;
use SeanJA\StatsCanAPI\Support\ArrayDeserializer;

class Status implements Deserializable
{
    public function __construct(
        public readonly int         $statusCode,
        public readonly string|null $statusRepresentationEn,
        public readonly string|null $statusRepresentationFr,
        public readonly string      $statusDescEn,
        public readonly string      $statusDescFr
    )
    {
    }

    #[\Override] public static function deserialize(array $data): static
    {
        $data['statusCode'] = (int)$data['statusCode'];
        $data['statusRepresentationEn'] = isset($data['statusRepresentationEn']) ? (string)$data['statusRepresentationEn'] : null;
        $data['statusRepresentationFr'] = isset($data['statusRepresentationFr']) ? (string)$data['statusRepresentationFr'] : null;
        $data['statusDescEn'] = (string)$data['statusDescEn'];
        $data['statusDescFr'] = (string)$data['statusDescFr'];
        return new static(...ArrayDeserializer::filterConstructorArgs(static::class, $data));
    }
}