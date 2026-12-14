<?php

declare(strict_types=1);

namespace SeanJA\StatsCanAPI\Requests;

use GuzzleHttp\Psr7\Request;

interface StatsCanAPIRequestInterface
{
    public function __invoke(): Request;
}