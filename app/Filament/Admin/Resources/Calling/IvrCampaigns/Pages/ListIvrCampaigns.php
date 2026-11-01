<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Calling\IvrCampaigns\Pages;

use App\Filament\Admin\Resources\Calling\IvrCampaigns\IvrCampaignResource;
use Filament\Resources\Pages\ListRecords;

final class ListIvrCampaigns extends ListRecords
{
    protected static string $resource = IvrCampaignResource::class;
}
