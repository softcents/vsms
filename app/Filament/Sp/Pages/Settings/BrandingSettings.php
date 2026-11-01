<?php

declare(strict_types=1);

namespace App\Filament\Sp\Pages\Settings;

use App\Models\User;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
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

final class BrandingSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Tabler::BrandSafari;

    protected static string|UnitEnum|null $navigationGroup = 'White-label & Brand';

    protected static ?string $navigationLabel = 'Brand & Logo Settings';

    protected static ?int $navigationSort = 1;

    protected static ?string $title = 'Reseller White-label Branding & Support Settings';

    protected static ?string $slug = 'settings/branding';

    protected string $view = 'filament-panels::pages.page';

    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    public function mount(): void
    {
        /** @var User $sp */
        $sp = Auth::user();

        if (empty($sp->referral_code)) {
            $sp->update([
                'referral_code' => 'SP' . strtoupper(substr(md5((string) $sp->id . uniqid()), 0, 6)),
            ]);
            $sp->refresh();
        }

        $slug = $sp->username ?: \Illuminate\Support\Str::slug($sp->name ?: 'reseller');
        $signupLink = (! empty($sp->custom_domain) && $sp->custom_domain_verified_at)
            ? 'https://' . $sp->custom_domain . '/register'
            : url($slug . '/' . $sp->id . '/register');
        $loginLink = (! empty($sp->custom_domain) && $sp->custom_domain_verified_at)
            ? 'https://' . $sp->custom_domain . '/login'
            : url($slug . '/' . $sp->id . '/login');

        $this->form->fill([
            'brand_name' => (string) ($sp->brand_name ?? $sp->company_name ?? ''),
            'brand_logo' => $sp->brand_logo,
            'support_phone' => (string) ($sp->support_phone ?? $sp->phone ?? ''),
            'support_email' => (string) ($sp->support_email ?? $sp->email ?? ''),
            'low_balance_threshold' => (float) ($sp->low_balance_threshold ?? 50.0),
            'brand_announcement' => (string) ($sp->brand_announcement ?? ''),
            'signup_link' => $signupLink,
            'login_link' => $loginLink,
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
                Section::make('1. White-label Brand Identity & Logo')
                    ->description('Configure your agency or brand name, custom logo, and customer support helpline.')
                    ->icon(Tabler::BrandSafari)
                    ->columns(2)
                    ->schema([
                        TextInput::make('brand_name')
                            ->label('Brand / Agency Display Name')
                            ->prefixIcon(Tabler::BuildingStore)
                            ->placeholder('e.g. Rahim Voice Telecom')
                            ->required(),

                        TextInput::make('low_balance_threshold')
                            ->label('Customer Low Balance Alert Threshold (BDT)')
                            ->prefix('৳')
                            ->numeric()
                            ->default(50)
                            ->minValue(1),

                        TextInput::make('support_phone')
                            ->label('Customer Support Helpline / WhatsApp')
                            ->prefixIcon(Tabler::Phone)
                            ->placeholder('e.g. +88017XXXXXXXX'),

                        TextInput::make('support_email')
                            ->label('Customer Support Email')
                            ->prefixIcon(Tabler::Mail)
                            ->email()
                            ->placeholder('support@yourbrand.com'),

                        FileUpload::make('brand_logo')
                            ->label('Custom Brand Logo (PNG / JPG / SVG)')
                            ->image()
                            ->disk('public')
                            ->directory('brand-logos')
                            ->visibility('public')
                            ->maxSize(2048)
                            ->columnSpanFull(),

                        Textarea::make('brand_announcement')
                            ->label('Customer Dashboard Welcome / Notice Banner (Optional)')
                            ->placeholder('Write a special announcement or notice to display on all your customers\' dashboards...')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),

                Section::make('2. Your Customer Signup & Login Links')
                    ->description('Share these links with your customers so they see your custom logo and branding when signing up or logging in.')
                    ->icon(Tabler::Link)
                    ->columns(2)
                    ->schema([
                        TextInput::make('signup_link')
                            ->label('Customer Registration Link')
                            ->prefixIcon(Tabler::UserPlus)
                            ->readOnly()
                            ->copyable()
                            ->dehydrated(false)
                            ->suffixAction(
                                Action::make('open_signup')
                                    ->label('Open')
                                    ->icon(Tabler::ExternalLink)
                                    ->url(fn ($state) => $state, shouldOpenInNewTab: true)
                            ),

                        TextInput::make('login_link')
                            ->label('Customer Login Link')
                            ->prefixIcon(Tabler::Login)
                            ->readOnly()
                            ->copyable()
                            ->dehydrated(false)
                            ->suffixAction(
                                Action::make('open_login')
                                    ->label('Open')
                                    ->icon(Tabler::ExternalLink)
                                    ->url(fn ($state) => $state, shouldOpenInNewTab: true)
                            ),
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

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Save Branding Settings')
                ->submit('save')
                ->color('primary')
                ->icon(Tabler::DeviceFloppy),
        ];
    }

    public function save(): void
    {
        /** @var User $sp */
        $sp = Auth::user();
        $state = $this->form->getState();

        $sp->update([
            'brand_name' => trim((string) ($state['brand_name'] ?? '')) ?: null,
            'brand_logo' => $state['brand_logo'] ?? null,
            'support_phone' => trim((string) ($state['support_phone'] ?? '')) ?: null,
            'support_email' => trim((string) ($state['support_email'] ?? '')) ?: null,
            'brand_announcement' => trim((string) ($state['brand_announcement'] ?? '')) ?: null,
            'low_balance_threshold' => max(1.0, (float) ($state['low_balance_threshold'] ?? 50.0)),
        ]);

        Notification::make()
            ->title('Branding Saved Successfully!')
            ->body('Your white-label brand name, logo, support helpline, and welcome banner have been updated.')
            ->success()
            ->send();
    }
}
