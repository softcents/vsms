<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Calling\TariffPlans\Pages;

use App\Filament\Sp\Resources\Calling\TariffPlans\TariffPlanResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

final class EditTariffPlan extends EditRecord
{
    protected static string $resource = TariffPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()->visible(fn () => $this->record->user_id === Auth::id()),
        ];
    }

    protected function authorizeAccess(): void
    {
        parent::authorizeAccess();

        if ($this->record->user_id !== Auth::id()) {
            abort(403, 'You can only edit your own custom tariff plans.');
        }
    }
}
