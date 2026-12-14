<?php

declare(strict_types=1);

namespace SeanJA\StatsCanAPI\Requests;

use GuzzleHttp\Psr7\Request;

class GetDataFromVectorByReferencePeriodRange implements StatsCanAPIRequestInterface
{
    public function __construct(
        private readonly array              $vectorIds,
        private readonly \DateTimeInterface $startRefPeriod,
        private readonly \DateTimeInterface $endDataPointReleaseDate
    )
    {
    }

    public function __invoke(): Request
    {
        $vectorIds = array_map(function ($id): string {
            if (is_int($id) && $id >= 0) {
                return (string)$id;
            }
            if (is_string($id) && ctype_digit($id)) {
                return $id;
            }
            throw new \InvalidArgumentException('vectorIds must contain non-negative integers');
        }, $this->vectorIds);

        if ($vectorIds === []) {
            throw new \InvalidArgumentException('vectorIds cannot be empty');
        }

        return new Request(
            'GET',
            'https://www150.statcan.gc.ca/t1/wds/rest/getDataFromVectorByReferencePeriodRange?' .
            'vectorIds=' . implode(',', $vectorIds) .
            '&startRefPeriod=' . $this->startRefPeriod->format('Y-m-d') .
            '&endReferencePeriod=' . $this->endDataPointReleaseDate->format('Y-m-d')
        );
    }
}