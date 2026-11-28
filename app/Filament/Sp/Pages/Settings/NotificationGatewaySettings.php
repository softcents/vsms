<?php

declare(strict_types=1);

namespace App\Filament\Sp\Pages\Settings;

use App\Models\User;
use App\Services\ResellerNotificationService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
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
use UnitEnum;

final class NotificationGatewaySettings extends Page
{
    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    protected static string|BackedEnum|null $navigationIcon = Tabler::MailFast;

    protected static string|UnitEnum|null $navigationGroup = 'White-label & Brand';

    protected static ?string $navigationLabel = 'SMS & Email Gateway';

    protected static ?int $navigationSort = 3;

    protected static ?string $title = 'Signup SMS & Email (SMTP) Gateway Settings';

    protected static ?string $slug = 'settings/notification-gateways';

    protected string $view = 'filament-panels::pages.page';

    public function mount(): void
    {
        /** @var User $sp */
        $sp = Auth::user();

        $sms = is_array($sp->sms_gateway_settings) ? $sp->sms_gateway_settings : [];
        $smtp = is_array($sp->smtp_settings) ? $sp->smtp_settings : [];

        $this->form->fill([
            'is_sms_gateway_active' => (bool) $sp->is_sms_gateway_active,
            'sms_require_signup_otp' => $sp->sms_require_signup_otp ?? true,
            'sms_provider' => (string) ($sms['provider'] ?? 'alphasms'),
            'sms_api_url' => (string) ($sms['api_url'] ?? 'https://api.sms.net.bd/sendsms'),
            'sms_http_method' => (string) ($sms['http_method'] ?? 'GET'),
            'sms_api_key' => (string) ($sms['api_key'] ?? ''),
            'sms_sender_id' => (string) ($sms['sender_id'] ?? ''),
            'sms_to_param' => (string) ($sms['to_param'] ?? 'to'),
            'sms_message_param' => (string) ($sms['message_param'] ?? 'msg'),
            'sms_api_key_param' => (string) ($sms['api_key_param'] ?? 'api_key'),
            'sms_sender_param' => (string) ($sms['sender_param'] ?? 'sender_id'),
            'sms_extra_params' => (string) ($sms['extra_params'] ?? ''),

            'is_smtp_active' => (bool) $sp->is_smtp_active,
            'smtp_host' => (string) ($smtp['host'] ?? ''),
            'smtp_port' => (int) ($smtp['port'] ?? 587),
            'smtp_encryption' => (string) ($smtp['encryption'] ?? 'tls'),
            'smtp_username' => (string) ($smtp['username'] ?? ''),
            'smtp_password' => (string) ($smtp['password'] ?? ''),
            'smtp_from_address' => (string) ($smtp['from_address'] ?? $sp->support_email ?? $sp->email ?? ''),
            'smtp_from_name' => (string) ($smtp['from_name'] ?? $sp->brand_name ?? $sp->company_name ?? $sp->name ?? ''),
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
                Section::make('1. Signup & Notification SMS Gateway')
                    ->description('Configure your own SMS Gateway API to send customer registration OTPs and account approval SMS notifications.')
                    ->icon(Tabler::DeviceMobileMessage)
                    ->columns(3)
                    ->schema([
                        Toggle::make('is_sms_gateway_active')
                            ->label('Enable Custom SMS Gateway')
                            ->default(false)
                            ->columnSpan(1),

                        Toggle::make('sms_require_signup_otp')
                            ->label('Require 6-Digit SMS OTP on Customer Signup')
                            ->default(true)
                            ->columnSpan(2),

                        Select::make('sms_provider')
                            ->label('SMS Gateway Preset')
                            ->prefixIcon(Tabler::Category)
                            ->options([
                                'alphasms' => 'Alpha SMS (api.sms.net.bd)',
                                'bulksmsbd' => 'BulkSMSBD (bulksmsbd.net)',
                                'greenweb' => 'GreenWeb BD (greenweb.com.bd)',
                                'elitbuzz' => 'ElitBuzz / MimSMS',
                                'custom' => 'Custom HTTP GET/POST API',
                            ])
                            ->default('alphasms')
                            ->live()
                            ->native(false)
                            ->afterStateUpdated(function (?string $state, callable $set): void {
                                match ($state) {
                                    'alphasms' => [
                                        $set('sms_api_url', 'https://api.sms.net.bd/sendsms'),
                                        $set('sms_http_method', 'GET'),
                                        $set('sms_api_key_param', 'api_key'),
                                        $set('sms_to_param', 'to'),
                                        $set('sms_message_param', 'msg'),
                                        $set('sms_sender_param', 'sender_id'),
                                        $set('sms_extra_params', ''),
                                    ],
                                    'bulksmsbd' => [
                                        $set('sms_api_url', 'http://bulksmsbd.net/api/smsapi'),
                                        $set('sms_http_method', 'GET'),
                                        $set('sms_api_key_param', 'api_key'),
                                        $set('sms_to_param', 'number'),
                                        $set('sms_message_param', 'message'),
                                        $set('sms_sender_param', 'senderid'),
                                        $set('sms_extra_params', 'type=text'),
                                    ],
                                    'greenweb' => [
                                        $set('sms_api_url', 'http://api.greenweb.com.bd/api.php'),
                                        $set('sms_http_method', 'GET'),
                                        $set('sms_api_key_param', 'token'),
                                        $set('sms_to_param', 'to'),
                                        $set('sms_message_param', 'message'),
                                        $set('sms_sender_param', ''),
                                        $set('sms_extra_params', ''),
                                    ],
                                    'elitbuzz' => [
                                        $set('sms_api_url', 'https://msg.elitbuzz-bd.com/smsapi'),
                                        $set('sms_http_method', 'GET'),
                                        $set('sms_api_key_param', 'api_key'),
                                        $set('sms_to_param', 'contacts'),
                                        $set('sms_message_param', 'msg'),
                                        $set('sms_sender_param', 'senderid'),
                                        $set('sms_extra_params', 'type=text'),
                                    ],
                                    default => null,
                                };
                            }),

                        Select::make('sms_http_method')
                            ->label('HTTP Method')
                            ->options([
                                'GET' => 'GET',
                                'POST' => 'POST',
                            ])
                            ->default('GET')
                            ->native(false),

                        TextInput::make('sms_api_url')
                            ->label('API Endpoint URL')
                            ->prefixIcon(Tabler::WorldWww)
                            ->placeholder('https://api.sms.net.bd/sendsms'),

                        TextInput::make('sms_api_key')
                            ->label('SMS API Key / Token')
                            ->prefixIcon(Tabler::Key)
                            ->password()
                            ->revealable()
                            ->placeholder('Enter your SMS API Key')
                            ->columnSpan(2),

                        TextInput::make('sms_sender_id')
                            ->label('Sender ID / CLI (Optional)')
                            ->prefixIcon(Tabler::IdBadge)
                            ->placeholder('e.g. 8809617623721 or BrandName'),

                        TextInput::make('sms_api_key_param')
                            ->label('API Key Param Name')
                            ->default('api_key'),

                        TextInput::make('sms_to_param')
                            ->label('Phone Number Param Name')
                            ->default('to'),

                        TextInput::make('sms_message_param')
                            ->label('Message Param Name')
                            ->default('msg'),

                        TextInput::make('sms_sender_param')
                            ->label('Sender ID Param Name')
                            ->default('sender_id'),

                        TextInput::make('sms_extra_params')
                            ->label('Extra Query Params (Optional)')
                            ->placeholder('e.g. type=text')
                            ->columnSpan(2),
                    ]),

                Section::make('2. Signup & Notification Email Gateway (SMTP)')
                    ->description('Configure your own SMTP server for customer signup email verification, password resets, and notifications.')
                    ->icon(Tabler::MailFast)
                    ->columns(3)
                    ->schema([
                        Toggle::make('is_smtp_active')
                            ->label('Enable Custom Email (SMTP) Gateway')
                            ->default(false)
                            ->columnSpanFull(),

                        TextInput::make('smtp_host')
                            ->label('SMTP Host')
                            ->prefixIcon(Tabler::Server)
                            ->placeholder('smtp.gmail.com or mail.yourdomain.com'),

                        TextInput::make('smtp_port')
                            ->label('SMTP Port')
                            ->numeric()
                            ->default(587)
                            ->placeholder('587'),

                        Select::make('smtp_encryption')
                            ->label('Encryption')
                            ->options([
                                'tls' => 'TLS (Port 587 Recommended)',
                                'ssl' => 'SSL (Port 465)',
                                'none' => 'None',
                            ])
                            ->default('tls')
                            ->native(false),

                        TextInput::make('smtp_username')
                            ->label('SMTP Username')
                            ->prefixIcon(Tabler::User)
                            ->placeholder('noreply@yourdomain.com'),

                        TextInput::make('smtp_password')
                            ->label('SMTP Password / App Password')
                            ->prefixIcon(Tabler::Lock)
                            ->password()
                            ->revealable()
                            ->placeholder('Enter SMTP password')
                            ->columnSpan(2),

                        TextInput::make('smtp_from_address')
                            ->label('From Email Address')
                            ->prefixIcon(Tabler::Mail)
                            ->email()
                            ->placeholder('noreply@yourdomain.com'),

                        TextInput::make('smtp_from_name')
                            ->label('From Sender Name')
                            ->prefixIcon(Tabler::BuildingStore)
                            ->placeholder('Your Brand Name')
                            ->columnSpan(2),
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

        if (! empty($state['is_sms_gateway_active']) && (empty(mb_trim((string) ($state['sms_api_url'] ?? ''))) || empty(mb_trim((string) ($state['sms_api_key'] ?? ''))))) {
            Notification::make()
                ->title('SMS API URL & Key Required')
                ->body('Please enter your SMS API URL and API Key before enabling the SMS Gateway.')
                ->danger()
                ->send();

            return;
        }

        if (! empty($state['is_smtp_active']) && (empty(mb_trim((string) ($state['smtp_host'] ?? ''))) || empty(mb_trim((string) ($state['smtp_from_address'] ?? ''))))) {
            Notification::make()
                ->title('SMTP Host & From Email Required')
                ->body('Please enter your SMTP Host and From Email Address before enabling the Email Gateway.')
                ->danger()
                ->send();

            return;
        }

        /** @var User $sp */
        $sp = Auth::user();

        $sp->update([
            'is_sms_gateway_active' => (bool) ($state['is_sms_gateway_active'] ?? false),
            'sms_require_signup_otp' => (bool) ($state['sms_require_signup_otp'] ?? true),
            'sms_gateway_settings' => [
                'provider' => (string) ($state['sms_provider'] ?? 'alphasms'),
                'api_url' => mb_trim((string) ($state['sms_api_url'] ?? '')),
                'http_method' => mb_strtoupper(mb_trim((string) ($state['sms_http_method'] ?? 'GET'))) ?: 'GET',
                'api_key' => mb_trim((string) ($state['sms_api_key'] ?? '')),
                'sender_id' => mb_trim((string) ($state['sms_sender_id'] ?? '')),
                'to_param' => mb_trim((string) ($state['sms_to_param'] ?? 'to')) ?: 'to',
                'message_param' => mb_trim((string) ($state['sms_message_param'] ?? 'msg')) ?: 'msg',
                'api_key_param' => mb_trim((string) ($state['sms_api_key_param'] ?? 'api_key')) ?: 'api_key',
                'sender_param' => mb_trim((string) ($state['sms_sender_param'] ?? '')),
                'extra_params' => mb_trim((string) ($state['sms_extra_params'] ?? '')),
            ],
            'is_smtp_active' => (bool) ($state['is_smtp_active'] ?? false),
            'smtp_settings' => [
                'host' => mb_trim((string) ($state['smtp_host'] ?? '')),
                'port' => (int) ($state['smtp_port'] ?: 587),
                'encryption' => mb_trim((string) ($state['smtp_encryption'] ?? 'tls')),
                'username' => mb_trim((string) ($state['smtp_username'] ?? '')),
                'password' => (string) ($state['smtp_password'] ?? ''),
                'from_address' => mb_trim((string) ($state['smtp_from_address'] ?? '')),
                'from_name' => mb_trim((string) ($state['smtp_from_name'] ?? '')),
            ],
        ]);

        Notification::make()
            ->title('Settings Saved Successfully!')
            ->body('Your custom Reseller SMS & Email (SMTP) Gateway settings have been updated.')
            ->success()
            ->send();
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Save SMS & Email Gateway Settings')
                ->submit('save')
                ->color('primary')
                ->icon(Tabler::DeviceFloppy),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('testSms')
                ->label('Send Test SMS')
                ->icon(Tabler::DeviceMobileMessage)
                ->color('info')
                ->outlined()
                ->form([
                    TextInput::make('test_phone')
                        ->label('Recipient Phone Number')
                        ->default(fn () => Auth::user()?->phone ?? '')
                        ->placeholder('017XXXXXXXX')
                        ->required(),
                ])
                ->action(function (array $data): void {
                    $state = $this->form->getState();
                    $brand = Auth::user()->brand_name ?: Auth::user()->company_name ?: Auth::user()->name;
                    $service = app(ResellerNotificationService::class);

                    $result = $service->sendSmsWithConfig([
                        'api_url' => mb_trim((string) ($state['sms_api_url'] ?? '')),
                        'http_method' => mb_strtoupper(mb_trim((string) ($state['sms_http_method'] ?? 'GET'))) ?: 'GET',
                        'api_key' => mb_trim((string) ($state['sms_api_key'] ?? '')),
                        'sender_id' => mb_trim((string) ($state['sms_sender_id'] ?? '')),
                        'to_param' => mb_trim((string) ($state['sms_to_param'] ?? 'to')) ?: 'to',
                        'message_param' => mb_trim((string) ($state['sms_message_param'] ?? 'msg')) ?: 'msg',
                        'api_key_param' => mb_trim((string) ($state['sms_api_key_param'] ?? 'api_key')) ?: 'api_key',
                        'sender_param' => mb_trim((string) ($state['sms_sender_param'] ?? '')),
                        'extra_params' => mb_trim((string) ($state['sms_extra_params'] ?? '')),
                    ], mb_trim((string) $data['test_phone']), "[{$brand}] Test SMS! Your Reseller Signup SMS Gateway is working properly.");

                    if ($result['success']) {
                        Notification::make()
                            ->title('Test SMS Sent!')
                            ->body($result['message'].(! empty($result['response']) ? ' ('.$result['response'].')' : ''))
                            ->success()
                            ->send();
                    } else {
                        Notification::make()
                            ->title('SMS Failed')
                            ->body($result['message'])
                            ->danger()
                            ->send();
                    }
                }),

            Action::make('testEmail')
                ->label('Send Test Email')
                ->icon(Tabler::MailFast)
                ->color('success')
                ->outlined()
                ->form([
                    TextInput::make('test_email')
                        ->label('Recipient Email Address')
                        ->email()
                        ->default(fn () => Auth::user()?->email ?? '')
                        ->placeholder('you@example.com')
                        ->required(),
                ])
                ->action(function (array $data): void {
                    $state = $this->form->getState();
                    $brand = mb_trim((string) ($state['smtp_from_name'] ?? '')) ?: (Auth::user()->brand_name ?: Auth::user()->company_name ?: Auth::user()->name);
                    $service = app(ResellerNotificationService::class);

                    $result = $service->sendTestEmail([
                        'host' => mb_trim((string) ($state['smtp_host'] ?? '')),
                        'port' => (int) ($state['smtp_port'] ?? 587),
                        'encryption' => mb_trim((string) ($state['smtp_encryption'] ?? 'tls')),
                        'username' => mb_trim((string) ($state['smtp_username'] ?? '')),
                        'password' => (string) ($state['smtp_password'] ?? ''),
                        'from_address' => mb_trim((string) ($state['smtp_from_address'] ?? '')),
                        'from_name' => $brand,
                    ], mb_trim((string) $data['test_email']), $brand);

                    if ($result['success']) {
                        Notification::make()
                            ->title('Test Email Sent!')
                            ->body($result['message'])
                            ->success()
                            ->send();
                    } else {
                        Notification::make()
                            ->title('SMTP Test Failed')
                            ->body($result['message'])
                            ->danger()
                            ->send();
                    }
                }),
        ];
    }
}
