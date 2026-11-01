<?php

declare(strict_types=1);

namespace App\Filament\User\Pages\Settings;

use App\Enums\UserNavigationGroup;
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

    protected static string|UnitEnum|null $navigationGroup = UserNavigationGroup::Settings;

    protected static ?string $navigationLabel = 'Custom Domain';

    protected static ?int $navigationSort = 4;

    protected static ?string $title = 'Custom Domain & Extension Realm';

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
        /** @var User $user */
        $user = Auth::user();
        $user->refresh();

        $domain = (string) ($user->custom_domain ?? '');

        if ($statusMessage === null) {
            if (! empty($domain) && $user->custom_domain_verified_at) {
                $statusMessage = 'Verified & Active (' . $user->custom_domain_verified_at->format('d M Y, h:i A') . ')';
            } elseif (! empty($domain)) {
                $statusMessage = 'Pending DNS Verification — Click "Verify DNS Now"';
            } else {
                $statusMessage = 'Not Configured (Using Default: ' . ($user->username ? $user->username . '-voicesms.whiteinfobd.com' : 'voicesms.whiteinfobd.com') . ')';
            }
        }

        $this->form->fill([
            'custom_domain' => $domain,
            'dns_status' => $statusMessage,
            'cname_target' => 'voicesms.whiteinfobd.com',
            'server_ip' => TenantDomainService::SERVER_IP,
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
                    ->description('Connect your own domain or subdomain (e.g. voice.yourbrand.com). Your SIP extensions will be created under this domain realm.')
                    ->icon(Tabler::WorldWww)
                    ->columns(2)
                    ->schema([
                        TextInput::make('custom_domain')
                            ->label('Domain or Subdomain Name')
                            ->prefix('https://')
                            ->placeholder('voice.yourbrand.com')
                            ->helperText('A subdomain such as voice.yourdomain.com is recommended.'),

                        TextInput::make('dns_status')
                            ->label('Current DNS Verification Status')
                            ->prefixIcon(Tabler::ShieldCheck)
                            ->disabled()
                            ->dehydrated(false),
                    ]),

                Section::make('2. DNS Record Setup Guide')
                    ->description('In your domain DNS manager (Cloudflare / cPanel / Namecheap), add either Option A (CNAME) or Option B (A Record) below.')
                    ->icon(Tabler::Server)
                    ->columns(2)
                    ->schema([
                        TextInput::make('cname_target')
                            ->label('Option A: CNAME Record Target (Recommended)')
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
                            ->helperText('Record Type: A  |  Name/Host: @ or voice  |  Value: ' . TenantDomainService::SERVER_IP),
                    ]),
            ]);
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Save Custom Domain')
                ->icon(Tabler::DeviceFloppy)
                ->color('primary')
                ->action('saveDomain'),

            Action::make('verifyDns')
                ->label('Verify DNS Now')
                ->icon(Tabler::Checklist)
                ->color('success')
                ->action('verifyDns'),

            Action::make('removeDomain')
                ->label('Remove Custom Domain')
                ->icon(Tabler::Trash)
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading('Remove Custom Domain?')
                ->modalDescription('Your account will revert to the default domain realm.')
                ->action('removeDomain')
                ->visible(fn (): bool => ! empty(Auth::user()?->custom_domain)),
        ];
    }

    public function saveDomain(): void
    {
        $state = $this->form->getState();
        $rawDomain = trim((string) ($state['custom_domain'] ?? ''));

        /** @var User $user */
        $user = Auth::user();

        if (empty($rawDomain)) {
            $this->removeDomain();
            return;
        }

        $clean = preg_replace('#^https?://#i', '', $rawDomain);
        $clean = strtolower(rtrim(trim($clean), '/'));

        if (! preg_match('/^(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,}$/i', $clean)) {
            Notification::make()
                ->title('Invalid Domain Format')
                ->body('Please enter a valid domain or subdomain name (e.g. voice.mycompany.com).')
                ->danger()
                ->send();
            return;
        }

        $existing = User::where('custom_domain', $clean)
            ->where('id', '!=', $user->id)
            ->first();

        if ($existing) {
            Notification::make()
                ->title('Domain Already in Use')
                ->body("The domain '{$clean}' is already linked to another account.")
                ->danger()
                ->send();
            return;
        }

        $isNewDomain = ($user->custom_domain !== $clean);

        $user->update([
            'custom_domain' => $clean,
            'custom_domain_verified_at' => $isNewDomain ? null : $user->custom_domain_verified_at,
        ]);

        Notification::make()
            ->title('Custom Domain Saved')
            ->body("Domain '{$clean}' saved. Please configure your DNS and click 'Verify DNS Now'.")
            ->success()
            ->send();

        $this->verifyDns(silentSuccess: false);
    }

    public function verifyDns(bool $silentSuccess = false): void
    {
        /** @var User $user */
        $user = Auth::user();
        $domain = trim((string) ($user->custom_domain ?? ''));

        if (empty($domain)) {
            Notification::make()
                ->title('No Domain Configured')
                ->body('Please enter and save a domain before verifying.')
                ->warning()
                ->send();
            return;
        }

        $tenantService = app(TenantDomainService::class);
        $result = $tenantService->verifyDns($domain);

        if ($result['verified']) {
            $user->update([
                'custom_domain_verified_at' => now(),
            ]);

            $this->fillFormState('✓ Verified & Active — DNS points to ' . ($result['ip'] ?? TenantDomainService::SERVER_IP));

            if (! $silentSuccess) {
                Notification::make()
                    ->title('DNS Verified Successfully!')
                    ->body("Your custom domain '{$domain}' is active and operational.")
                    ->success()
                    ->send();
            }
        } else {
            $this->fillFormState('✗ DNS Not Verified — ' . $result['message']);

            Notification::make()
                ->title('DNS Verification Failed')
                ->body($result['message'])
                ->danger()
                ->send();
        }
    }

    public function removeDomain(): void
    {
        /** @var User $user */
        $user = Auth::user();
        $user->update([
            'custom_domain' => null,
            'custom_domain_verified_at' => null,
        ]);

        $this->fillFormState('Not Configured');

        Notification::make()
            ->title('Custom Domain Removed')
            ->body('Custom domain cleared. Your account is now using the default domain.')
            ->info()
            ->send();
    }
}
