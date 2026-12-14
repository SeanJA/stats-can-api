<?php

declare(strict_types=1);

namespace SeanJA\StatsCanAPI\Interfaces;

interface Deserializable
{
    public static function deserialize(array $data): static;
}