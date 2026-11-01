<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Calling\Campaigns\Pages;

use App\Filament\Sp\Resources\Calling\Campaigns\CampaignResource;
use Filament\Resources\Pages\ListRecords;

final class ListCampaigns extends ListRecords
{
    protected static string $resource = CampaignResource::class;
}
