<?php

declare(strict_types=1);

namespace App\Filament\Sp\Pages\Settings;

use App\Models\User;
use App\Support\Payment\Drivers\PipraPayDriver;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use LaraZeus\Tabler\Tabler;
use Throwable;
use UnitEnum;

final class PaymentGatewaySettings extends Page
{
    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    protected static string|BackedEnum|null $navigationIcon = Tabler::BuildingBank;

    protected static string|UnitEnum|null $navigationGroup = 'Billing & Finance';

    protected static ?string $navigationLabel = 'PipraPay Gateway';

    protected static ?int $navigationSort = 4;

    protected static ?string $title = 'Reseller PipraPay Payment Gateway Settings';

    protected static ?string $slug = 'settings/payment-gateway';

    protected string $view = 'filament-panels::pages.page';

    public function mount(): void
    {
        /** @var User $sp */
        $sp = Auth::user();

        $this->form->fill([
            'is_piprapay_active' => (bool) $sp->is_piprapay_active,
            'piprapay_api_key' => (string) ($sp->piprapay_api_key ?? ''),
            'piprapay_base_url' => (string) ($sp->piprapay_base_url ?: 'https://epay.softcents.com/api'),
            'webhook_url' => url('/webhooks/piprapay'),
        ]);
    }

    public function defaultForm(Schema $schema): Schema
    {
        return $schema->statePath('data');
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('PipraPay Merchant API Credentials')
                    ->description('Add your own PipraPay API Key so customer wallet top-ups via bKash, Nagad, or Rocket are deposited directly into your PipraPay merchant account.')
                    ->icon(Tabler::BuildingBank)
                    ->columns(2)
                    ->schema([
                        Toggle::make('is_piprapay_active')
                            ->label('Enable Direct Customer Payment Collection (PipraPay)')
                            ->columnSpanFull(),

                        TextInput::make('piprapay_api_key')
                            ->label('PipraPay Merchant API Key')
                            ->prefixIcon(Tabler::Key)
                            ->password()
                            ->revealable()
                            ->placeholder('Enter your MHS-PIPRAPAY-API-KEY'),

                        TextInput::make('piprapay_base_url')
                            ->label('API Base URL')
                            ->prefixIcon(Tabler::WorldWww)
                            ->default('https://epay.softcents.com/api'),

                        TextInput::make('webhook_url')
                            ->label('Webhook Callback URL (Optional Info)')
                            ->prefixIcon(Tabler::Link)
                            ->readOnly()
                            ->copyable()
                            ->dehydrated(false)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([EmbeddedSchema::make('form')])
                    ->id('form')
                    ->livewireSubmitHandler('save')
                    ->footer([
                        Actions::make($this->getFormActions()),
                    ]),
            ]);
    }

    public function save(): void
    {
        $state = $this->form->getState();
        $apiKey = mb_trim((string) ($state['piprapay_api_key'] ?? ''));
        $baseUrl = mb_trim((string) ($state['piprapay_base_url'] ?? '')) ?: 'https://epay.softcents.com/api';
        $active = (bool) ($state['is_piprapay_active'] ?? false);

        if ($active && empty($apiKey)) {
            Notification::make()
                ->title('API Key Required')
                ->body('Please provide your PipraPay API Key before enabling direct payment collection.')
                ->danger()
                ->send();

            return;
        }

        /** @var User $sp */
        $sp = Auth::user();
        $sp->update([
            'is_piprapay_active' => $active,
            'piprapay_api_key' => $apiKey ?: null,
            'piprapay_base_url' => $baseUrl,
        ]);

        Notification::make()
            ->title('Settings Saved!')
            ->body('Your PipraPay payment gateway configuration has been updated.')
            ->success()
            ->send();
    }

    public function testConnection(): void
    {
        $state = $this->form->getState();
        $apiKey = mb_trim((string) ($state['piprapay_api_key'] ?? ''));
        $baseUrl = mb_trim((string) ($state['piprapay_base_url'] ?? '')) ?: 'https://epay.softcents.com/api';

        if (empty($apiKey)) {
            Notification::make()
                ->title('API Key Missing')
                ->body('Please enter your PipraPay API key first.')
                ->danger()
                ->send();

            return;
        }

        try {
            $driver = new PipraPayDriver([
                'api_key' => $apiKey,
                'base_url' => $baseUrl,
            ]);

            $result = $driver->testConnection();

            if ($result['success']) {
                Notification::make()
                    ->title('Connection Successful!')
                    ->body('Your PipraPay API credentials are valid and ready to receive customer payments.')
                    ->success()
                    ->send();
            } else {
                Notification::make()
                    ->title('Connection Failed')
                    ->body($result['message'])
                    ->danger()
                    ->send();
            }
        } catch (Throwable $e) {
            Notification::make()
                ->title('Connection Error')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Save PipraPay Settings')
                ->submit('save')
                ->color('primary')
                ->icon(Tabler::DeviceFloppy),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('testConnection')
                ->label('Test PipraPay Connection')
                ->icon(Tabler::PlugConnected)
                ->color('info')
                ->outlined()
                ->action(fn () => $this->testConnection()),
        ];
    }
}
