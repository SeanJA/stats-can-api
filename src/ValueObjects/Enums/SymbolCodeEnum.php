<?php

declare(strict_types=1);

namespace SeanJA\StatsCanAPI\ValueObjects\Enums;
enum SymbolCodeEnum: int
{
    case NONE = 0;
    case PRELIMINARY = 1;
    case REVISED = 3;
}
