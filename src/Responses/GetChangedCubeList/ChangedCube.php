<?php

declare(strict_types=1);

namespace SeanJA\StatsCanAPI\Responses\GetChangedCubeList;

use SeanJA\StatsCanAPI\ValueObjects\ProductId;

class ChangedCube
{
    public function __construct(
        public readonly int                $responseStatusCode,
        public readonly ProductId          $productId,
        public readonly \DateTimeImmutable $releaseTime,
    )
    {
    }

    /**
     * @param array $data
     * @return self
     * @throws \Exception
     */
    public static function deserialize(array $data): self
    {
        return new self(
            (int)$data['responseStatusCode'],
            new ProductId((int)$data['productId']),
            new \DateTimeImmutable((string)$data['releaseTime'])
        );
    }
}