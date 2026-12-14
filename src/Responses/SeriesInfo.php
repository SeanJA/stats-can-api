<?php

declare(strict_types=1);

namespace SeanJA\StatsCanAPI\Responses;

use SeanJA\StatsCanAPI\Interfaces\Deserializable;
use SeanJA\StatsCanAPI\Support\ArrayDeserializer;
use SeanJA\StatsCanAPI\ValueObjects\Coordinate;
use SeanJA\StatsCanAPI\ValueObjects\ProductId;

abstract class SeriesInfo implements Deserializable, ResponseInterface
{
    public function __construct(
        public readonly int         $responseStatusCode,
        public readonly ProductId   $productId,
        public readonly Coordinate  $coordinate,
        public readonly int         $vectorId,
        public readonly int|null    $frequencyCode,
        public readonly int|null    $scalarFactorCode,
        public readonly int|null    $decimals,
        public readonly int|null    $terminated,
        public readonly string|null $seriesTitleEn,
        public readonly string|null $seriesTitleFr,
        public readonly int|null    $memberUomCode
    )
    {
    }

    #[\Override] public static function fromResponse(array $response): static
    {
        $object = $response[0]['object'];
        // normalize the data
        $object['seriesTitleEn'] = $object['SeriesTitleEn'] ?? null;
        $object['seriesTitleFr'] = $object['SeriesTitleFr'] ?? null;
        unset(
            $object['SeriesTitleEn'],
            $object['SeriesTitleFr']
        );

        return static::deserialize($object);
    }

    #[\Override] public static function deserialize(array $data): static
    {
        $data['responseStatusCode'] = (int)$data['responseStatusCode'];
        $data['coordinate'] = Coordinate::deserialize($data['coordinate']);
        $data['productId'] = new ProductId((int)$data['productId']);
        $data['vectorId'] = (int)$data['vectorId'];
        foreach (['frequencyCode', 'scalarFactorCode', 'decimals', 'terminated', 'memberUomCode'] as $field) {
            if (array_key_exists($field, $data) && $data[$field] !== null) {
                $data[$field] = (int)$data[$field];
            }
        }
        return new static(...ArrayDeserializer::filterConstructorArgs(static::class, $data));
    }
}