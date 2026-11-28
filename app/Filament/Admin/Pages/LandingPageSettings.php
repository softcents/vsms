<?php

declare(strict_types=1);

namespace App\Filament\Admin\Pages;

use App\Enums\AdminNavigationGroup;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use LaraZeus\Tabler\Tabler;
use UnitEnum;

final class LandingPageSettings extends Page
{
    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    protected static string|BackedEnum|null $navigationIcon = Tabler::Layout;

    protected static string|UnitEnum|null $navigationGroup = AdminNavigationGroup::Settings;

    protected static ?string $navigationLabel = 'Website Landing Page';

    protected static ?string $title = 'Website Landing Page Settings (A to Z)';

    protected static ?string $slug = 'settings/landing-page';

    protected static ?int $navigationSort = 2;

    protected string $view = 'filament-panels::pages.page';

    public function mount(): void
    {
        $settingsPath = storage_path('app/landing_page_settings.json');
        $settings = [];
        if (file_exists($settingsPath)) {
            $settings = json_decode(file_get_contents($settingsPath), true) ?: [];
        }

        $this->form->fill([
            'phone' => $settings['phone'] ?? '09617510222',
            'active_hours' => $settings['active_hours'] ?? '10AM - 5PM',
            'email' => $settings['email'] ?? 'support@softcents.com',
            'brand_name' => $settings['brand_name'] ?? 'TEXTSMS',

            'slider_title' => $settings['slider_title'] ?? 'বাল্ক ভয়েস এসএমএস সেবা',
            'slider_keywords' => $settings['slider_keywords'] ?? 'Voice OTP, Audio Broadcast, Bulk Voice Call, IVR Campaign',
            'slider_description' => $settings['slider_description'] ?? 'আপনার ব্যবসার বার্তা এখন পৌঁছাবে আরও দ্রুত ও নির্ভরযোগ্যভাবে। আমরা আপনার জন্য সব ধরনের ভয়েস কল ও ব্রডকাস্ট সেবা সহজ করে দিই।',
            'banner_btn1_text' => $settings['banner_btn1_text'] ?? 'Buy Now',
            'banner_btn1_link' => $settings['banner_btn1_link'] ?? '#pricing',

            // Starter Package
            'plan_starter_title' => $settings['plan_starter_title'] ?? 'Starter Package',
            'plan_starter_price' => $settings['plan_starter_price'] ?? '500.00',
            'plan_starter_duration' => $settings['plan_starter_duration'] ?? 'yearly',
            'plan_starter_non_masking' => $settings['plan_starter_non_masking'] ?? '0.35',
            'plan_starter_pulse' => $settings['plan_starter_pulse'] ?? '15 Sec',

            // Basic Package
            'plan_basic_title' => $settings['plan_basic_title'] ?? 'Basic Package',
            'plan_basic_price' => $settings['plan_basic_price'] ?? '1,250.00',
            'plan_basic_duration' => $settings['plan_basic_duration'] ?? 'yearly',
            'plan_basic_non_masking' => $settings['plan_basic_non_masking'] ?? '0.32',
            'plan_basic_pulse' => $settings['plan_basic_pulse'] ?? '15 Sec',

            // Standard Package
            'plan_standard_title' => $settings['plan_standard_title'] ?? 'Standard Package',
            'plan_standard_price' => $settings['plan_standard_price'] ?? '2,500.00',
            'plan_standard_duration' => $settings['plan_standard_duration'] ?? 'yearly',
            'plan_standard_non_masking' => $settings['plan_standard_non_masking'] ?? '0.30',
            'plan_standard_pulse' => $settings['plan_standard_pulse'] ?? '15 Sec',

            // Business Package
            'plan_business_title' => $settings['plan_business_title'] ?? 'Business Package',
            'plan_business_price' => $settings['plan_business_price'] ?? '5,000.00',
            'plan_business_duration' => $settings['plan_business_duration'] ?? 'yearly',
            'plan_business_non_masking' => $settings['plan_business_non_masking'] ?? '0.25',
            'plan_business_pulse' => $settings['plan_business_pulse'] ?? '15 Sec',

            // Social & Footer
            'facebook_url' => $settings['facebook_url'] ?? 'https://www.facebook.com',
            'twitter_url' => $settings['twitter_url'] ?? 'https://twitter.com',
            'youtube_url' => $settings['youtube_url'] ?? 'https://www.youtube.com',
            'copyright_text' => $settings['copyright_text'] ?? '© 2026 softcents.com. All Rights Reserved.',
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
                Section::make('1. Contact Information & Header Bar')
                    ->description('Update phone number, active support hours, and contact email displayed at the top bar.')
                    ->icon(Tabler::Phone)
                    ->schema([
                        TextInput::make('phone')
                            ->label('Contact Phone Number')
                            ->required(),
                        TextInput::make('active_hours')
                            ->label('Support Hours')
                            ->placeholder('e.g. 10AM - 5PM')
                            ->required(),
                        TextInput::make('email')
                            ->label('Support Email Address')
                            ->email()
                            ->required(),
                        TextInput::make('brand_name')
                            ->label('Brand Name')
                            ->required(),
                    ])->columns(2),

                Section::make('2. Hero Banner Content')
                    ->description('Customize the main hero title, animated rotating keywords, description and call-to-action button.')
                    ->icon(Tabler::Sparkles)
                    ->schema([
                        TextInput::make('slider_title')
                            ->label('Main Headline Title')
                            ->required(),
                        TextInput::make('slider_keywords')
                            ->label('Animated Rotating Words (Comma separated)')
                            ->helperText('Words that animate on the hero banner, separated by comma')
                            ->required(),
                        Textarea::make('slider_description')
                            ->label('Headline Subtitle / Description')
                            ->rows(3)
                            ->columnSpanFull(),
                        TextInput::make('banner_btn1_text')
                            ->label('Action Button Label')
                            ->required(),
                        TextInput::make('banner_btn1_link')
                            ->label('Action Button Link URL')
                            ->required(),
                    ])->columns(2),

                Section::make('3. Standard Package Tariff (Most Popular)')
                    ->description('Configure the featured package rates and pricing.')
                    ->icon(Tabler::Star)
                    ->schema([
                        TextInput::make('plan_standard_title')
                            ->label('Plan Title')
                            ->required(),
                        TextInput::make('plan_standard_price')
                            ->label('Price (BDT)')
                            ->prefix('৳')
                            ->required(),
                        TextInput::make('plan_standard_duration')
                            ->label('Duration')
                            ->required(),
                        TextInput::make('plan_standard_non_masking')
                            ->label('Voice Pulse Rate')
                            ->prefix('৳')
                            ->required(),
                        TextInput::make('plan_standard_pulse')
                            ->label('Pulse Duration')
                            ->placeholder('15 Sec')
                            ->required(),
                    ])->columns(3),

                Section::make('4. Other Packages Tariff Rates')
                    ->description('Configure rates for Starter, Basic, and Business packages.')
                    ->icon(Tabler::Tag)
                    ->schema([
                        // Starter
                        TextInput::make('plan_starter_title')->label('Starter Plan Name'),
                        TextInput::make('plan_starter_price')->label('Starter Price')->prefix('৳'),
                        TextInput::make('plan_starter_non_masking')->label('Starter Pulse Rate')->prefix('৳'),
                        TextInput::make('plan_starter_pulse')->label('Starter Pulse Duration')->placeholder('15 Sec'),

                        // Basic
                        TextInput::make('plan_basic_title')->label('Basic Plan Name'),
                        TextInput::make('plan_basic_price')->label('Basic Price')->prefix('৳'),
                        TextInput::make('plan_basic_non_masking')->label('Basic Pulse Rate')->prefix('৳'),
                        TextInput::make('plan_basic_pulse')->label('Basic Pulse Duration')->placeholder('15 Sec'),

                        // Business
                        TextInput::make('plan_business_title')->label('Business Plan Name'),
                        TextInput::make('plan_business_price')->label('Business Price')->prefix('৳'),
                        TextInput::make('plan_business_non_masking')->label('Business Pulse Rate')->prefix('৳'),
                        TextInput::make('plan_business_pulse')->label('Business Pulse Duration')->placeholder('15 Sec'),
                    ])->columns(4),

                Section::make('5. Social Links & Footer Copyright')
                    ->description('Links to your social media profiles and footer copyright notice.')
                    ->icon(Tabler::BrandFacebook)
                    ->schema([
                        TextInput::make('facebook_url')->label('Facebook URL')->url(),
                        TextInput::make('twitter_url')->label('Twitter / X URL')->url(),
                        TextInput::make('youtube_url')->label('YouTube URL')->url(),
                        TextInput::make('copyright_text')->label('Footer Copyright Notice')->columnSpanFull(),
                    ])->columns(3),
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

        $settingsPath = storage_path('app/landing_page_settings.json');
        file_put_contents($settingsPath, json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        Notification::make()
            ->title('Website Settings Saved Successfully')
            ->body('All landing page changes are now live on vsms.softcents.com!')
            ->success()
            ->send();
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Save All Website Settings')
                ->submit('save')
                ->color('primary')
                ->icon(Tabler::DeviceFloppy),
        ];
    }
}
