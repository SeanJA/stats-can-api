<?php

declare(strict_types=1);

namespace SeanJA\StatsCanAPI\ValueObjects;

use JsonSerializable;

/**
 * Representative / default view product ID for a table:
 */
class ProductId implements JsonSerializable
{
    public readonly string $subject;
    public readonly string $productType;
    public readonly string $sequentialNumbers;
    public readonly string|null $tableOrCube;

    public function __construct(
        public readonly int $value
    )
    {
        if ($this->value < 0) {
            throw new \InvalidArgumentException('product id must be a positive number');
        }

        $productId = (string)$this->value;
        if (strlen($productId) > 10) {
            throw new \InvalidArgumentException('product id must be less than 10 digits long');
        }
        if (strlen($productId) < 8) {
            throw new \InvalidArgumentException('product id must be at least 8 digits long');
        }
        if (strlen($productId) !== 8 && strlen($productId) !== 10) {
            throw new \InvalidArgumentException('product id must be 8 or 10 digits long');
        }

        $this->subject = substr($productId, 0, 2);
        $this->productType = substr($productId, 2, 2);
        $this->sequentialNumbers = substr($productId, 4, 4);
        if (strlen($productId) === 10) {
            $this->tableOrCube = substr($productId, 8, 2);
        } else {
            $this->tableOrCube = null;
        }
    }

    #[\Override] public function jsonSerialize(): mixed
    {
        return (int)(string)$this;
    }

    public function __toString(): string
    {
        return $this->subject
            . $this->productType
            . $this->sequentialNumbers
            . ($this->tableOrCube ?? '');
    }
}