<?php

declare(strict_types=1);

namespace App\Filament\Sp\Pages\Settings;

use App\Models\User;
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
use Illuminate\Support\Facades\Auth;
use LaraZeus\Tabler\Tabler;
use UnitEnum;

final class LandingPageSettings extends Page
{
    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    protected static string|BackedEnum|null $navigationIcon = Tabler::Layout;

    protected static string|UnitEnum|null $navigationGroup = 'White-label & Brand';

    protected static ?string $navigationLabel = 'Website Landing Page';

    protected static ?string $title = 'Website Landing Page Settings (White-label)';

    protected static ?string $slug = 'settings/landing-page';

    protected static ?int $navigationSort = 2;

    protected string $view = 'filament-panels::pages.page';

    public function mount(): void
    {
        /** @var User $user */
        $user = Auth::user();

        $settings = $user->getLandingPageSettings();

        $this->form->fill([
            'phone' => (string) ($settings['phone'] ?? $user->support_phone ?? $user->phone ?? ''),
            'active_hours' => (string) ($settings['active_hours'] ?? '10AM - 6PM'),
            'email' => (string) ($settings['email'] ?? $user->support_email ?? $user->email ?? ''),
            'brand_name' => (string) ($settings['brand_name'] ?? $user->brand_name ?? $user->company_name ?? $user->name ?? ''),

            'slider_title' => (string) ($settings['slider_title'] ?? ($user->brand_name.' - ভয়েস এসএমএস সেবা')),
            'slider_keywords' => (string) ($settings['slider_keywords'] ?? 'Voice OTP, Audio Broadcast, Bulk Calling, Campaign Analytics'),
            'slider_description' => (string) ($settings['slider_description'] ?? ($user->brand_announcement ?: ($user->brand_name.' এর নির্ভরযোগ্য ভয়েস কল ও এসএমএস সেবা'))),
            'banner_btn1_text' => (string) ($settings['banner_btn1_text'] ?? 'Get Started'),
            'banner_btn1_link' => (string) ($settings['banner_btn1_link'] ?? '#pricing'),

            // Starter
            'plan_starter_title' => (string) ($settings['plan_starter_title'] ?? 'Starter Package'),
            'plan_starter_price' => (string) ($settings['plan_starter_price'] ?? '500.00'),
            'plan_starter_duration' => (string) ($settings['plan_starter_duration'] ?? 'yearly'),
            'plan_starter_non_masking' => (string) ($settings['plan_starter_non_masking'] ?? number_format((float) $user->effective_pulse_rate, 2)),
            'plan_starter_pulse' => (string) ($settings['plan_starter_pulse'] ?? '15 Sec'),

            // Basic
            'plan_basic_title' => (string) ($settings['plan_basic_title'] ?? 'Basic Package'),
            'plan_basic_price' => (string) ($settings['plan_basic_price'] ?? '1,250.00'),
            'plan_basic_duration' => (string) ($settings['plan_basic_duration'] ?? 'yearly'),
            'plan_basic_non_masking' => (string) ($settings['plan_basic_non_masking'] ?? number_format((float) $user->effective_pulse_rate, 2)),
            'plan_basic_pulse' => (string) ($settings['plan_basic_pulse'] ?? '15 Sec'),

            // Standard
            'plan_standard_title' => (string) ($settings['plan_standard_title'] ?? 'Standard Package'),
            'plan_standard_price' => (string) ($settings['plan_standard_price'] ?? '2,500.00'),
            'plan_standard_duration' => (string) ($settings['plan_standard_duration'] ?? 'yearly'),
            'plan_standard_non_masking' => (string) ($settings['plan_standard_non_masking'] ?? number_format((float) $user->effective_pulse_rate, 2)),
            'plan_standard_pulse' => (string) ($settings['plan_standard_pulse'] ?? '15 Sec'),

            // Business
            'plan_business_title' => (string) ($settings['plan_business_title'] ?? 'Business Package'),
            'plan_business_price' => (string) ($settings['plan_business_price'] ?? '5,000.00'),
            'plan_business_duration' => (string) ($settings['plan_business_duration'] ?? 'yearly'),
            'plan_business_non_masking' => (string) ($settings['plan_business_non_masking'] ?? number_format((float) $user->effective_pulse_rate, 2)),
            'plan_business_pulse' => (string) ($settings['plan_business_pulse'] ?? '15 Sec'),

            // About & Footer
            'about_us' => (string) ($settings['about_us'] ?? ($user->brand_name.' is a reliable telecom & voice messaging solution provider.')),
            'facebook_url' => (string) ($settings['facebook_url'] ?? ''),
            'twitter_url' => (string) ($settings['twitter_url'] ?? ''),
            'youtube_url' => (string) ($settings['youtube_url'] ?? ''),
            'copyright_text' => (string) ($settings['copyright_text'] ?? ('© '.date('Y').' '.($user->brand_name ?: $user->name).'. All Rights Reserved.')),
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
                Section::make('1. Contact & Helpline Info')
                    ->description('These contacts will be displayed on the top bar and footer of your custom website landing page.')
                    ->icon(Tabler::Phone)
                    ->schema([
                        TextInput::make('brand_name')
                            ->label('Brand / Agency Display Name')
                            ->required(),
                        TextInput::make('phone')
                            ->label('Customer Helpline Phone')
                            ->required(),
                        TextInput::make('email')
                            ->label('Support Email Address')
                            ->email()
                            ->required(),
                        TextInput::make('active_hours')
                            ->label('Active Support Hours')
                            ->placeholder('e.g. 10AM - 6PM')
                            ->required(),
                    ])->columns(2),

                Section::make('2. Hero Banner Content')
                    ->description('Customize the headline title, rotating keywords, and description shown to visitors on your landing page.')
                    ->icon(Tabler::Sparkles)
                    ->schema([
                        TextInput::make('slider_title')
                            ->label('Hero Main Headline')
                            ->required(),
                        TextInput::make('slider_keywords')
                            ->label('Animated Rotating Words (Comma separated)')
                            ->required(),
                        Textarea::make('slider_description')
                            ->label('Hero Description / Tagline')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])->columns(2),

                Section::make('3. Featured Package (Standard Plan)')
                    ->description('Configure the most popular package featured on your website.')
                    ->icon(Tabler::Star)
                    ->schema([
                        TextInput::make('plan_standard_title')->label('Plan Title')->required(),
                        TextInput::make('plan_standard_price')->label('Price (BDT)')->prefix('৳')->required(),
                        TextInput::make('plan_standard_duration')->label('Duration')->required(),
                        TextInput::make('plan_standard_non_masking')->label('Voice Pulse Rate')->prefix('৳')->required(),
                        TextInput::make('plan_standard_pulse')->label('Pulse Duration')->placeholder('15 Sec')->required(),
                    ])->columns(3),

                Section::make('4. Other Pricing Packages')
                    ->description('Configure rates for Starter, Basic, and Business packages shown to your customers.')
                    ->icon(Tabler::Tag)
                    ->schema([
                        // Starter
                        TextInput::make('plan_starter_title')->label('Starter Plan Name')->required(),
                        TextInput::make('plan_starter_price')->label('Starter Price')->prefix('৳')->required(),
                        TextInput::make('plan_starter_non_masking')->label('Starter Pulse Rate')->prefix('৳')->required(),
                        TextInput::make('plan_starter_pulse')->label('Starter Pulse Duration')->placeholder('15 Sec')->required(),

                        // Basic
                        TextInput::make('plan_basic_title')->label('Basic Plan Name')->required(),
                        TextInput::make('plan_basic_price')->label('Basic Price')->prefix('৳')->required(),
                        TextInput::make('plan_basic_non_masking')->label('Basic Pulse Rate')->prefix('৳')->required(),
                        TextInput::make('plan_basic_pulse')->label('Basic Pulse Duration')->placeholder('15 Sec')->required(),

                        // Business
                        TextInput::make('plan_business_title')->label('Business Plan Name')->required(),
                        TextInput::make('plan_business_price')->label('Business Price')->prefix('৳')->required(),
                        TextInput::make('plan_business_non_masking')->label('Business Pulse Rate')->prefix('৳')->required(),
                        TextInput::make('plan_business_pulse')->label('Business Pulse Duration')->placeholder('15 Sec')->required(),
                    ])->columns(4),

                Section::make('5. About Us & Footer Info')
                    ->description('Configure the About Us description and footer copyright line.')
                    ->icon(Tabler::InfoCircle)
                    ->schema([
                        Textarea::make('about_us')
                            ->label('About Us Text')
                            ->rows(3)
                            ->columnSpanFull(),
                        TextInput::make('facebook_url')
                            ->label('Facebook Page URL')
                            ->url(),
                        TextInput::make('twitter_url')
                            ->label('Twitter / X URL')
                            ->url(),
                        TextInput::make('youtube_url')
                            ->label('YouTube Channel URL')
                            ->url(),
                        TextInput::make('copyright_text')
                            ->label('Footer Copyright Notice')
                            ->required(),
                    ])->columns(2),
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
        /** @var User $user */
        $user = Auth::user();

        $formData = $this->form->getState();

        $user->update([
            'landing_page_settings' => $formData,
            'brand_name' => $formData['brand_name'] ?? $user->brand_name,
            'support_phone' => $formData['phone'] ?? $user->support_phone,
            'support_email' => $formData['email'] ?? $user->support_email,
        ]);

        Notification::make()
            ->title('Landing page settings updated successfully!')
            ->body('Your white-label website landing page has been updated.')
            ->success()
            ->send();
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Save All Landing Page Settings')
                ->submit('save')
                ->color('primary')
                ->icon(Tabler::DeviceFloppy),
        ];
    }
}
