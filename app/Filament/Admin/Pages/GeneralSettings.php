<?php

declare(strict_types=1);

namespace App\Filament\Admin\Pages;

use App\Enums\AdminNavigationGroup;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Storage;
use LaraZeus\Tabler\Tabler;
use UnitEnum;

final class GeneralSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Tabler::Photo;

    protected static string|UnitEnum|null $navigationGroup = AdminNavigationGroup::Settings;

    protected static ?string $navigationLabel = 'Brand & Logo Settings';

    protected static ?string $title = 'System Brand & Logo Settings';

    protected static ?string $slug = 'settings/branding';

    protected static ?int $navigationSort = 1;

    protected string $view = 'filament-panels::pages.page';

    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $publicBrandingDir = storage_path('app/public/branding');
        if (! is_dir($publicBrandingDir)) {
            @mkdir($publicBrandingDir, 0775, true);
        }

        // Ensure current logos exist in branding folder for preview
        if (! file_exists($publicBrandingDir . '/logo.png') && file_exists(public_path('logo.png'))) {
            @copy(public_path('logo.png'), $publicBrandingDir . '/logo.png');
        }

        if (! file_exists($publicBrandingDir . '/logo-white.png') && file_exists(public_path('logo-white.png'))) {
            @copy(public_path('logo-white.png'), $publicBrandingDir . '/logo-white.png');
        }

        if (! file_exists($publicBrandingDir . '/favicon.png') && file_exists(public_path('favicon.png'))) {
            @copy(public_path('favicon.png'), $publicBrandingDir . '/favicon.png');
        }

        $this->form->fill([
            'logo' => file_exists($publicBrandingDir . '/logo.png') ? 'branding/logo.png' : null,
            'logo_white' => file_exists($publicBrandingDir . '/logo-white.png') ? 'branding/logo-white.png' : null,
            'favicon' => file_exists($publicBrandingDir . '/favicon.png') ? 'branding/favicon.png' : null,
            'app_name' => cache('system_app_name', config('app.name', 'Voice Call')),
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
                Section::make('1. Website Main Logo (Light Background)')
                    ->description('This is the primary logo displayed on light backgrounds, sidebar header, login screen, and email notifications.')
                    ->icon(Tabler::Sun)
                    ->schema([
                        FileUpload::make('logo')
                            ->label('Main Logo (Light Mode)')
                            ->image()
                            ->disk('public')
                            ->directory('branding')
                            ->visibility('public')
                            ->imagePreviewHeight('80')
                            ->helperText('Recommended size: Height ~45px, transparent background PNG or SVG.')
                            ->maxSize(4096),
                    ]),

                Section::make('2. Website Dark Mode Logo (Dark Background)')
                    ->description('This logo is displayed when users or admins view the portal in dark mode.')
                    ->icon(Tabler::Moon)
                    ->schema([
                        FileUpload::make('logo_white')
                            ->label('Dark Mode Logo')
                            ->image()
                            ->disk('public')
                            ->directory('branding')
                            ->visibility('public')
                            ->imagePreviewHeight('80')
                            ->helperText('Recommended size: Height ~45px, white or light colored transparent PNG.')
                            ->maxSize(4096),
                    ]),

                Section::make('3. Website Favicon')
                    ->description('The small icon displayed on browser tabs next to the page title.')
                    ->icon(Tabler::AppWindow)
                    ->schema([
                        FileUpload::make('favicon')
                            ->label('Browser Favicon')
                            ->image()
                            ->disk('public')
                            ->directory('branding')
                            ->visibility('public')
                            ->imagePreviewHeight('48')
                            ->helperText('Recommended size: 32x32px or 64x64px square PNG.')
                            ->maxSize(1024),
                    ]),

                Section::make('4. System Brand Name')
                    ->description('Set application display name.')
                    ->icon(Tabler::Adjustments)
                    ->schema([
                        TextInput::make('app_name')
                            ->label('Application / Brand Name')
                            ->placeholder('Voice Call')
                            ->helperText('Displayed in the browser tab title and panel headers.')
                            ->maxLength(100),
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
                ->label('Save Logo & Branding')
                ->submit('save')
                ->color('primary')
                ->icon(Tabler::DeviceFloppy),
        ];
    }

    public function save(): void
    {
        $state = $this->form->getState();

        $publicBrandingDir = storage_path('app/public/branding');
        if (! is_dir($publicBrandingDir)) {
            @mkdir($publicBrandingDir, 0775, true);
        }

        // 1. Handle Light Logo
        if (! empty($state['logo'])) {
            $uploadedPath = Storage::disk('public')->path($state['logo']);
            if (file_exists($uploadedPath)) {
                if (file_exists(public_path('logo.png')) && realpath($uploadedPath) !== realpath(public_path('logo.png'))) {
                    @copy(public_path('logo.png'), public_path('logo.png.bak'));
                }
                @copy($uploadedPath, public_path('logo.png'));
                if (realpath($uploadedPath) !== realpath($publicBrandingDir . '/logo.png')) {
                    @copy($uploadedPath, $publicBrandingDir . '/logo.png');
                }
                @chmod(public_path('logo.png'), 0664);
            }
        }

        // 2. Handle Dark Mode Logo
        if (! empty($state['logo_white'])) {
            $uploadedPath = Storage::disk('public')->path($state['logo_white']);
            if (file_exists($uploadedPath)) {
                if (file_exists(public_path('logo-white.png')) && realpath($uploadedPath) !== realpath(public_path('logo-white.png'))) {
                    @copy(public_path('logo-white.png'), public_path('logo-white.png.bak'));
                }
                @copy($uploadedPath, public_path('logo-white.png'));
                if (realpath($uploadedPath) !== realpath($publicBrandingDir . '/logo-white.png')) {
                    @copy($uploadedPath, $publicBrandingDir . '/logo-white.png');
                }
                @chmod(public_path('logo-white.png'), 0664);
            }
        }

        // 3. Handle Favicon
        if (! empty($state['favicon'])) {
            $uploadedPath = Storage::disk('public')->path($state['favicon']);
            if (file_exists($uploadedPath)) {
                @copy($uploadedPath, public_path('favicon.png'));
                if (realpath($uploadedPath) !== realpath($publicBrandingDir . '/favicon.png')) {
                    @copy($uploadedPath, $publicBrandingDir . '/favicon.png');
                }
                @chmod(public_path('favicon.png'), 0664);
            }
        }

        // 4. Handle App Name
        if (isset($state['app_name'])) {
            cache()->forever('system_app_name', trim((string) $state['app_name']));
        }

        // Touch files to update mtime for cache-busting
        if (file_exists(public_path('logo.png'))) {
            @touch(public_path('logo.png'));
        }
        if (file_exists(public_path('logo-white.png'))) {
            @touch(public_path('logo-white.png'));
        }
        if (file_exists(public_path('favicon.png'))) {
            @touch(public_path('favicon.png'));
        }

        Notification::make()
            ->title('Logo & Branding Saved Successfully!')
            ->body('New logo and branding have been saved and applied across the entire system.')
            ->success()
            ->send();
    }
}
