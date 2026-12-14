<?php

declare(strict_types=1);

namespace SeanJA\StatsCanAPI\Responses;

use SeanJA\StatsCanAPI\Interfaces\Deserializable;
use SeanJA\StatsCanAPI\Support\ArrayDeserializer;

class DownloadableFile implements ResponseInterface, Deserializable
{
    public function __construct(
        public readonly string $uri
    )
    {
    }

    #[\Override] public static function fromResponse(array $response): static
    {
        return static::deserialize([
            'uri' => $response['object']
        ]);
    }

    #[\Override] public static function deserialize(array $data): static
    {
        $data['uri'] = (string)$data['uri'];
        return new static(...ArrayDeserializer::filterConstructorArgs(static::class, $data));
    }
}