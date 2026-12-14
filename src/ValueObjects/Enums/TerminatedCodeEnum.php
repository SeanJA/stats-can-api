<?php

declare(strict_types=1);

namespace SeanJA\StatsCanAPI\ValueObjects\Enums;
enum TerminatedCodeEnum: int
{
    case ACTIVE = 0;
    case TERMINATED = 1;
}
