<?php

declare(strict_types=1);

namespace SeanJA\StatsCanAPI\Support;

final class ArrayDeserializer
{
    /**
     * Keep only the array keys that match constructor parameter names so that
     * additional fields returned by the API do not break deserialization.
     *
     * @template T of object
     * @param class-string<T> $class
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public static function filterConstructorArgs(string $class, array $data): array
    {
        /** @var array<class-string, array<string, true>> $allowedKeys */
        static $allowedKeys = [];

        if (!isset($allowedKeys[$class])) {
            $constructor = (new \ReflectionClass($class))->getConstructor();
            $allowedKeys[$class] = [];
            if ($constructor !== null) {
                foreach ($constructor->getParameters() as $parameter) {
                    $allowedKeys[$class][$parameter->getName()] = true;
                }
            }
        }

        return array_intersect_key($data, $allowedKeys[$class]);
    }
}
