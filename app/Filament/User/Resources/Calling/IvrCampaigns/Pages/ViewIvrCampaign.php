<?php

declare(strict_types=1);

namespace App\Filament\User\Resources\Calling\IvrCampaigns\Pages;

use App\Filament\User\Resources\Calling\IvrCampaigns\IvrCampaignResource;
use Filament\Resources\Pages\ViewRecord;

final class ViewIvrCampaign extends ViewRecord
{
    protected static string $resource = IvrCampaignResource::class;
}
