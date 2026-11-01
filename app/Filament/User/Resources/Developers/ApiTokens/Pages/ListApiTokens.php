<?php

declare(strict_types=1);

namespace App\Filament\User\Resources\Developers\ApiTokens\Pages;

use App\Filament\User\Resources\Developers\ApiTokens\ApiTokensResource;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Enums\Width;
use Illuminate\Database\Eloquent\Model;
use LaraZeus\Tabler\Tabler;
use Webbingbrasil\FilamentCopyActions\Actions\CopyAction;

final class ListApiTokens extends ListRecords
{
    protected static string $resource = ApiTokensResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('ip_whitelist')
                ->label('IP Whitelist')
                ->icon(Tabler::ShieldCheck)
                ->color('info')
                ->outlined()
                ->modalHeading('API IP Whitelist Security')
                ->modalDescription('Restrict API calls to specific server IP addresses. Calls originating from unlisted IPs will be rejected with Error 2003.')
                ->modalWidth(Width::Medium)
                ->fillForm(fn () => [
                    'is_ip_whitelist_enabled' => (bool) auth()->user()?->is_ip_whitelist_enabled,
                    'api_ip_whitelist' => auth()->user()?->api_ip_whitelist,
                ])
                ->schema([
                    \Filament\Forms\Components\Toggle::make('is_ip_whitelist_enabled')
                        ->label('Enable IP Whitelisting')
                        ->helperText('When enabled, only requests from the listed IP addresses will be accepted.'),
                    \Filament\Forms\Components\Textarea::make('api_ip_whitelist')
                        ->label('Allowed Server IP Addresses')
                        ->placeholder("103.145.23.1\n103.145.23.2\n192.168.1.0/24")
                        ->rows(4)
                        ->helperText('Enter your server or hosting IP addresses (one per line or comma-separated). Your current IP: ' . (request()->header('CF-Connecting-IP') ?? request()->ip())),
                ])
                ->action(function (array $data) {
                    auth()->user()->update([
                        'is_ip_whitelist_enabled' => (bool) $data['is_ip_whitelist_enabled'],
                        'api_ip_whitelist' => $data['api_ip_whitelist'],
                    ]);

                    \Filament\Notifications\Notification::make()
                        ->title('IP Whitelist settings updated successfully.')
                        ->success()
                        ->send();
                }),
            CreateAction::make()
                ->label('Create API Token')
                ->createAnother(false)
                ->modalWidth(Width::Small)
                ->schema([
                    TextInput::make('name')
                        ->prefixIcon(Tabler::Key)
                        ->label('Token Name')
                        ->placeholder('My API Token')
                        ->required(),
                    DatePicker::make('expires_at')
                        ->prefixIcon(Tabler::Calendar)
                        ->label('Expiration Date')
                        ->placeholder('Never Expires')
                        ->native(false)
                        ->nullable()
                        ->minDate(today()),
                ])
                ->using(function (array $data): Model {
                    $newToken = auth()->user()->createToken(
                        name: $data['name'],
                        expiresAt: $data['expires_at'] ? Carbon::parse($data['expires_at']) : null
                    );

                    $this->replaceMountedAction('copyAction', [
                        'token' => $newToken->plainTextToken,
                    ]);

                    return $newToken->accessToken;
                })
                ->after(fn () => $this->mountAction('copyAction')),
            Action::make('copyAction')
                ->label('Token Created')
                ->modalHeading('API Token Created')
                ->modalDescription('Please copy your API token now. You will not be able to see it again.')
                ->modalWidth(Width::Small)
                ->modalSubmitAction(false)
                ->extraAttributes([
                    'style' => 'display:none;',
                ])
                ->closeModalByClickingAway(false)
                ->schema(function (array $arguments) {
                    return [
                        TextInput::make('token')
                            ->label('Token')
                            ->default($arguments['token'])
                            ->suffixAction(CopyAction::make()),
                    ];
                }),
        ];
    }
}
