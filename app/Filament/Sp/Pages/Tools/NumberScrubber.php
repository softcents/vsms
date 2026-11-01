<?php

declare(strict_types=1);

namespace App\Filament\Sp\Pages\Tools;

use App\Filament\User\Pages\Tools\NumberScrubber as BaseNumberScrubber;
use BackedEnum;
use LaraZeus\Tabler\Tabler;
use UnitEnum;

final class NumberScrubber extends BaseNumberScrubber
{
    protected static string|BackedEnum|null $navigationIcon = Tabler::DeviceMobileMessage;

    protected static string|UnitEnum|null $navigationGroup = 'Voice & SIP';

    protected static ?string $navigationLabel = 'Number Scrubber';

    protected static ?int $navigationSort = 6;

    protected static ?string $title = 'Reseller Telecom Number Scrubber & Cost Estimator';

    protected static ?string $slug = 'tools/number-scrubber';
}
