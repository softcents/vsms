<?php

declare(strict_types=1);

namespace App\Filament\User\Resources\Calling\IvrCampaigns\Pages;

use App\Filament\User\Resources\Calling\IvrCampaigns\IvrCampaignResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

final class ListIvrCampaigns extends ListRecords
{
    protected static string $resource = IvrCampaignResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Create IVR Campaign'),
        ];
    }
}
