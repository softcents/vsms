<?php

declare(strict_types=1);

namespace App\Filament\Sp\Pages\Settings;

use App\Models\User;
use App\Services\TenantDomainService;
use BackedEnum;
use Filament\Actions\Action;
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

final class CustomDomainSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Tabler::WorldWww;

    protected static string|UnitEnum|null $navigationGroup = 'White-label & Brand';

    protected static ?string $navigationLabel = 'Custom Domain';

    protected static ?int $navigationSort = 2;

    protected static ?string $title = 'Reseller Custom Domain & Portal Links';

    protected static ?string $slug = 'settings/custom-domain';

    protected string $view = 'filament-panels::pages.page';

    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $this->fillFormState();
    }

    protected function fillFormState(?string $statusMessage = null): void
    {
        /** @var User $sp */
        $sp = Auth::user();
        $sp->refresh();

        $domain = (string) ($sp->custom_domain ?? '');
        $slug = $sp->username ?: \Illuminate\Support\Str::slug($sp->name ?: 'reseller');

        $signupUrl = ! empty($domain)
            ? 'https://' . $domain . '/register'
            : url($slug . '/' . $sp->id . '/register');

        $loginUrl = ! empty($domain)
            ? 'https://' . $domain . '/login'
            : url($slug . '/' . $sp->id . '/login');

        if ($statusMessage === null) {
            if (! empty($domain) && $sp->custom_domain_verified_at) {
                $statusMessage = 'Verified & Active (' . $sp->custom_domain_verified_at->format('d M Y, h:i A') . ')';
            } elseif (! empty($domain)) {
                $statusMessage = 'Pending DNS Verification — Click "Verify DNS Now"';
            } else {
                $statusMessage = 'Not Configured (Using Default Portal Links)';
            }
        }

        $this->form->fill([
            'custom_domain' => $domain,
            'dns_status' => $statusMessage,
            'cname_target' => 'voicesms.whiteinfobd.com',
            'server_ip' => TenantDomainService::SERVER_IP,
            'signup_url' => $signupUrl,
            'login_url' => $loginUrl,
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
                Section::make('1. Connect Your Custom Domain or Subdomain')
                    ->description('Connect your own domain or subdomain (e.g. voice.yourbrand.com). Customers visiting this domain will see your custom brand, logo, and payment gateway.')
                    ->icon(Tabler::WorldWww)
                    ->columns(2)
                    ->schema([
                        TextInput::make('custom_domain')
                            ->label('Domain or Subdomain Name')
                            ->prefix('https://')
                            ->placeholder('voice.yourbrand.com')
                            ->helperText('Using a subdomain such as voice.yourbrand.com or portal.yourbrand.com is recommended.'),

                        TextInput::make('dns_status')
                            ->label('Current DNS Verification Status')
                            ->prefixIcon(Tabler::ShieldCheck)
                            ->disabled()
                            ->dehydrated(false),
                    ]),

                Section::make('2. DNS Record Setup Guide (Add Either Record in Your Domain DNS Panel)')
                    ->description('In your domain DNS manager (Cloudflare / cPanel / Namecheap), add either Option A (CNAME) or Option B (A Record) below.')
                    ->icon(Tabler::Server)
                    ->columns(2)
                    ->schema([
                        TextInput::make('cname_target')
                            ->label('Option A: CNAME Record Target (Recommended for Subdomains)')
                            ->prefix('CNAME ➔ voice ➔')
                            ->readOnly()
                            ->copyable()
                            ->dehydrated(false)
                            ->helperText('Record Type: CNAME  |  Name/Host: voice  |  Target: voicesms.whiteinfobd.com'),

                        TextInput::make('server_ip')
                            ->label('Option B: A Record Server IPv4 Address')
                            ->prefix('A Record ➔ @ / voice ➔')
                            ->readOnly()
                            ->copyable()
                            ->dehydrated(false)
                            ->helperText('Record Type: A  |  Name/Host: @ or voice  |  IPv4: ' . TenantDomainService::SERVER_IP),
                    ]),

                Section::make('3. Customer Signup & Login Portal Links')
                    ->description('Share these two portal links with your customers.')
                    ->icon(Tabler::Link)
                    ->columns(2)
                    ->schema([
                        TextInput::make('signup_url')
                            ->label('Customer Signup / Registration Link')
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

                        TextInput::make('login_url')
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
                ->label('Save & Verify Domain')
                ->submit('save')
                ->color('primary')
                ->icon(Tabler::DeviceFloppy),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('verifyDns')
                ->label('Verify DNS Now')
                ->icon(Tabler::Refresh)
                ->color('success')
                ->action(fn (TenantDomainService $tenantService) => $this->verifyDns($tenantService)),

            Action::make('removeDomain')
                ->label('Disconnect Domain')
                ->icon(Tabler::Trash)
                ->color('danger')
                ->outlined()
                ->requiresConfirmation()
                ->visible(fn (): bool => ! empty(Auth::user()?->custom_domain))
                ->action(fn () => $this->removeDomain()),
        ];
    }

    public function save(TenantDomainService $tenantService): void
    {
        /** @var User $sp */
        $sp = Auth::user();
        $state = $this->form->getState();

        $domain = strtolower(trim((string) ($state['custom_domain'] ?? '')));
        $domain = preg_replace('#^https?://#', '', $domain);
        $domain = explode('/', $domain)[0];
        $domain = explode(':', $domain)[0];

        if (empty($domain)) {
            $this->removeDomain();

            return;
        }

        if (! preg_match('/^(?!:\/\/)([a-zA-Z0-9-_]+\.)+[a-zA-Z]{2,}$/', $domain)) {
            Notification::make()
                ->title('Invalid Domain Format')
                ->body('Please enter a valid domain or subdomain name (e.g. voice.yourbrand.com).')
                ->danger()
                ->send();

            return;
        }

        if ($tenantService->isPlatformDomain($domain)) {
            Notification::make()
                ->title('Reserved Domain')
                ->body('This domain name is reserved by the main system and cannot be used as a custom domain.')
                ->danger()
                ->send();

            return;
        }

        $existing = User::where('custom_domain', $domain)
            ->where('id', '!=', $sp->id)
            ->exists();

        if ($existing) {
            Notification::make()
                ->title('Domain Already Registered')
                ->body('This custom domain is already registered by another reseller.')
                ->danger()
                ->send();

            return;
        }

        $sp->update([
            'custom_domain' => $domain,
        ]);

        $this->verifyDns($tenantService);
    }

    public function verifyDns(TenantDomainService $tenantService): void
    {
        /** @var User $sp */
        $sp = Auth::user();
        $sp->refresh();

        $domain = (string) ($sp->custom_domain ?? '');
        if (empty($domain)) {
            Notification::make()
                ->title('No Domain Configured')
                ->body('Please enter and save a domain first.')
                ->warning()
                ->send();

            return;
        }

        $result = $tenantService->verifyDomainDns($domain);

        if ($result['verified']) {
            $sp->update(['custom_domain_verified_at' => now()]);
            $this->fillFormState('Verified & Active — ' . $result['message']);

            Notification::make()
                ->title('DNS Verified Successfully!')
                ->body($result['message'])
                ->success()
                ->send();
        } else {
            $this->fillFormState('Pending / Failed — ' . $result['message']);

            Notification::make()
                ->title('DNS Verification Pending')
                ->body($result['message'])
                ->warning()
                ->send();
        }
    }

    public function removeDomain(): void
    {
        /** @var User $sp */
        $sp = Auth::user();

        $sp->update([
            'custom_domain' => null,
            'custom_domain_verified_at' => null,
        ]);

        $this->fillFormState();

        Notification::make()
            ->title('Custom Domain Disconnected')
            ->body('Your custom domain mapping has been removed.')
            ->info()
            ->send();
    }
}
