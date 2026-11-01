<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Calling\IvrCampaigns\Pages;

use App\Filament\Admin\Resources\Calling\IvrCampaigns\IvrCampaignResource;
use Filament\Resources\Pages\ViewRecord;

final class ViewIvrCampaign extends ViewRecord
{
    protected static string $resource = IvrCampaignResource::class;
}
