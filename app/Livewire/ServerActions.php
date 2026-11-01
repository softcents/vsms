<?php

declare(strict_types=1);

namespace App\Livewire;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Notifications\Notification;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Process;
use Livewire\Component;

final class ServerActions extends Component implements HasActions, HasSchemas
{
    use InteractsWithActions;
    use InteractsWithSchemas;

    public function render(): View
    {
        return view('livewire.server-actions');
    }

    public function restartQueueAction(): Action
    {
        return Action::make('restartQueue')
            ->label('Restart Queue Workers')
            ->icon(Heroicon::OutlinedArrowPath)
            ->color('danger')
            ->requiresConfirmation()
            ->modalHeading('Restart Queue Workers?')
            ->modalDescription('This will gracefully restart all RabbitMQ background queue workers. Any jobs currently being processed will finish first. Continue?')
            ->modalSubmitActionLabel('Yes, restart')
            ->action(function () {
                Process::run('php artisan queue:restart');

                Notification::make()
                    ->title('Queue workers restarting')
                    ->body('RabbitMQ workers have received the restart signal and are reloading.')
                    ->success()
                    ->send();
            });
    }

    public function restartFreeSwitchAction(): Action
    {
        return Action::make('restartFreeSwitch')
            ->label('Restart FreeSWITCH')
            ->icon(Heroicon::OutlinedArrowPath)
            ->color('danger')
            ->requiresConfirmation()
            ->modalHeading('Restart Docker FreeSWITCH?')
            ->modalDescription('This will restart the FreeSWITCH voice container. Any active calls may be dropped. Continue?')
            ->modalSubmitActionLabel('Yes, restart')
            ->action(function () {
                Process::run('sudo docker restart voice-pro-freeswitch');

                Notification::make()
                    ->title('FreeSWITCH is restarting')
                    ->body('The restart command has been sent to Docker FreeSWITCH. Active calls may be dropped, and the voice service will be back online in a few seconds.')
                    ->success()
                    ->send();
            });
    }

    public function actionsGroup(): ActionGroup
    {
        return ActionGroup::make([
            $this->restartQueueAction(),
            $this->restartFreeSwitchAction(),
        ])
            ->label('Server')
            ->size('md')
            ->color('gray')
            ->hiddenLabel(false)
            ->icon(Heroicon::OutlinedServer);
    }
}
