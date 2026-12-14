<?php

declare(strict_types=1);

namespace SeanJA\StatsCanAPI\Responses;

interface ResponseInterface
{
    public static function fromResponse(array $response): static;
}