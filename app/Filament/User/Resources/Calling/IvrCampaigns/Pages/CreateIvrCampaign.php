<?php

declare(strict_types=1);

namespace App\Filament\User\Resources\Calling\IvrCampaigns\Pages;

use App\Actions\CreateNewIvrCampaign;
use App\Filament\User\Resources\Calling\IvrCampaigns\IvrCampaignResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Throwable;

final class CreateIvrCampaign extends CreateRecord
{
    protected static string $resource = IvrCampaignResource::class;

    /**
     * @throws Throwable
     */
    protected function handleRecordCreation(array $data): Model
    {
        return app(CreateNewIvrCampaign::class)->handle(auth()->user(), $data);
    }
}
