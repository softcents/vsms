<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Affiliate\Pages;

use App\Filament\Admin\Resources\Affiliate\AffiliateCommissionResource;
use Filament\Resources\Pages\ListRecords;

final class ListAffiliateCommissions extends ListRecords
{
    protected static string $resource = AffiliateCommissionResource::class;
}
