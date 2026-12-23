<?php

namespace NobelzSushank\Bsad\Facades;

use Illuminate\Support\Facades\Facade;
use NobelzSushank\Bsad\Converters\BsadConverter;

/**
 * @method static \NobelzSushank\Bsad\ValueObjects\BsDate|\Carbon\CarbonImmutable getStartOfDay(string|int ...$args)
 * @method static \NobelzSushank\Bsad\ValueObjects\BsDate|\Carbon\CarbonImmutable getEndOfDay(string|int ...$args)
 */
class NepaliDateConverter extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return BsadConverter::class;
    }
}