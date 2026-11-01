<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Affiliate\Pages;

use App\Filament\Admin\Resources\Affiliate\AffiliatePayoutResource;
use Filament\Resources\Pages\ListRecords;

final class ListAffiliatePayouts extends ListRecords
{
    protected static string $resource = AffiliatePayoutResource::class;
}
