<?php

declare(strict_types=1);

namespace App\Filament\User\Resources\Calling\Campaigns\Pages;

use App\Actions\CreateNewCampaign;
use App\Exceptions\BusinessException;
use App\Filament\User\Resources\Calling\Campaigns\CampaignResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Throwable;

final class CreateCampaign extends CreateRecord
{
    protected static string $resource = CampaignResource::class;

    protected static ?string $title = 'Create Voice Campaign';

    public function getMaxContentWidth(): \Filament\Support\Enums\Width|string|null
    {
        return \Filament\Support\Enums\Width::Full;
    }

    /**
     * @throws Throwable
     */
    protected function handleRecordCreation(array $data): Model
    {
        try {
            return app(CreateNewCampaign::class)->handle(auth()->user(), $data);
        } catch (Throwable $e) {
            Notification::make()
                ->title('Campaign Creation Failed')
                ->body($e instanceof BusinessException ? $e->getMessage() : ($e->getMessage() ?: 'Something went wrong while creating the campaign.'))
                ->danger()
                ->persistent()
                ->send();

            $this->halt();
        }
    }
}
