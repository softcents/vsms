<?php

declare(strict_types=1);

namespace App\Filament\User\Pages;

use App\Enums\UserNavigationGroup;
use App\Models\UserTtsSetting;
use App\Support\TTS\Drivers\AzureTTSDriver;
use App\Support\TTS\Drivers\ElevenLabsTTSDriver;
use App\Support\TTS\Drivers\GoogleTTSDriver;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use LaraZeus\Tabler\Tabler;
use Throwable;
use UnitEnum;

final class MyTtsSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Tabler::Microphone;

    protected static string|UnitEnum|null $navigationGroup = UserNavigationGroup::Developers;

    protected static ?string $navigationLabel = 'TTS API Settings';

    protected static ?int $navigationSort = 1;

    protected static ?string $title = 'Text-to-Speech (TTS) Provider Settings';

    protected static ?string $slug = 'settings/tts';

    protected string $view = 'filament-panels::pages.page';

    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $setting = UserTtsSetting::where('user_id', Auth::id())->first();

        $this->form->fill([
            'default_engine' => $setting?->default_engine ?? 'azure',
            'azure_key' => $setting?->azure_key ?? '',
            'azure_region' => $setting?->azure_region ?? 'southeastasia',
            'google_api_key' => $setting?->google_api_key ?? '',
            'elevenlabs_api_key' => $setting?->elevenlabs_api_key ?? '',
            'elevenlabs_model_id' => $setting?->elevenlabs_model_id ?? 'eleven_multilingual_v2',
        ]);
    }

    public function defaultForm(Schema $schema): Schema
    {
        return $schema
            ->statePath('data');
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Default Voice Provider')
                    ->description('Select which TTS engine to use by default when generating IVR or audio prompts')
                    ->icon(Tabler::Category)
                    ->schema([
                        Radio::make('default_engine')
                            ->label('Active Provider')
                            ->options([
                                'azure' => 'Microsoft Azure Speech Services',
                                'google' => 'Google Cloud Text-to-Speech',
                                'elevenlabs' => 'ElevenLabs AI Voice',
                            ])
                            ->default('azure')
                            ->required(),
                    ]),

                Section::make('Microsoft Azure Speech Services')
                    ->description('Connect your Microsoft Azure Cognitive Services Speech account')
                    ->icon(Tabler::BrandWindows)
                    ->columns(2)
                    ->schema([
                        TextInput::make('azure_key')
                            ->label('Azure Subscription Key')
                            ->placeholder('Paste your Azure Speech API key here')
                            ->password()
                            ->revealable()
                            ->helperText('From Azure Portal -> Cognitive Services -> Keys and Endpoint')
                            ->columnSpan(1),

                        TextInput::make('azure_region')
                            ->label('Azure Service Region')
                            ->placeholder('southeastasia')
                            ->default('southeastasia')
                            ->helperText('e.g. southeastasia, eastus, centralindia, westeurope')
                            ->columnSpan(1),
                    ]),

                Section::make('Google Cloud Text-to-Speech')
                    ->description('Connect your Google Cloud Text-to-Speech API')
                    ->icon(Tabler::BrandGoogle)
                    ->schema([
                        TextInput::make('google_api_key')
                            ->label('Google Cloud API Key')
                            ->placeholder('Paste your Google Cloud API key (e.g. AIzaSy...)')
                            ->password()
                            ->revealable()
                            ->helperText('Create from Google Cloud Console -> APIs & Services -> Credentials -> Create API Key (with Cloud Text-to-Speech API enabled).')
                            ->columnSpanFull(),
                    ]),

                Section::make('ElevenLabs AI Voice')
                    ->description('Connect your ElevenLabs API account for high quality human-like voices')
                    ->icon(Tabler::Microphone)
                    ->columns(2)
                    ->schema([
                        TextInput::make('elevenlabs_api_key')
                            ->label('ElevenLabs API Key')
                            ->placeholder('Paste your ElevenLabs API key (e.g. xi-...)')
                            ->password()
                            ->revealable()
                            ->helperText('From elevenlabs.io -> Profile Settings -> API Keys')
                            ->columnSpan(1),

                        Select::make('elevenlabs_model_id')
                            ->label('Voice Model')
                            ->options([
                                'eleven_multilingual_v2' => 'Eleven Multilingual v2 (Best Quality & Bengali Support)',
                                'eleven_flash_v2_5' => 'Eleven Flash v2.5 (Fastest Latency)',
                                'eleven_turbo_v2_5' => 'Eleven Turbo v2.5',
                            ])
                            ->default('eleven_multilingual_v2')
                            ->columnSpan(1),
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

    /**
     * @return array<Action>
     */
    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Save All Credentials')
                ->submit('save')
                ->color('primary')
                ->icon(Tabler::DeviceFloppy)
                ->keyBindings(['mod+s']),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('testVoice')
                ->label('Test Voice Connection')
                ->icon(Tabler::Volume)
                ->color('info')
                ->outlined()
                ->form([
                    Select::make('test_provider')
                        ->label('Select Provider to Test')
                        ->options([
                            'azure' => 'Microsoft Azure Speech',
                            'google' => 'Google Cloud TTS',
                            'elevenlabs' => 'ElevenLabs AI',
                        ])
                        ->default(fn () => $this->data['default_engine'] ?? 'azure')
                        ->required(),
                    TextInput::make('test_text')
                        ->label('Test Phrase')
                        ->default('Welcome to our voice broadcasting service.')
                        ->required(),
                ])
                ->action(function (array $data): void {
                    $provider = $data['test_provider'];
                    $text = $data['test_text'];
                    $formData = $this->form->getState();

                    try {
                        match ($provider) {
                            'azure' => $this->executeTestAzure($formData, $text),
                            'google' => $this->executeTestGoogle($formData, $text),
                            'elevenlabs' => $this->executeTestElevenLabs($formData, $text),
                        };

                        Notification::make()
                            ->title(ucfirst($provider) . ' Connected Successfully!')
                            ->body('API Key verified and test speech generated cleanly.')
                            ->success()
                            ->send();
                    } catch (Throwable $e) {
                        Notification::make()
                            ->title(ucfirst($provider) . ' Verification Failed')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),
        ];
    }

    private function executeTestAzure(array $data, string $text): void
    {
        $key = ! empty($data['azure_key']) ? trim($data['azure_key']) : config('services.azure.tts.key');
        $region = ! empty($data['azure_region']) ? trim($data['azure_region']) : 'southeastasia';

        if (empty($key)) {
            throw new \RuntimeException('Please enter your Azure Subscription Key first.');
        }

        $driver = new AzureTTSDriver($key, $region);
        $audio = $driver->speak($text, 'bn-BD', 'female', 'bn-BD-NabanitaNeural');

        if (empty($audio)) {
            throw new \RuntimeException('Azure returned empty audio data.');
        }
    }

    private function executeTestGoogle(array $data, string $text): void
    {
        $key = ! empty($data['google_api_key']) ? trim($data['google_api_key']) : config('services.google.tts.key');

        if (empty($key)) {
            throw new \RuntimeException('Please enter your Google Cloud API Key first.');
        }

        $driver = new GoogleTTSDriver($key);
        $audio = $driver->speak($text, 'bn-BD', 'FEMALE', 'bn-BD-Wavenet-A');

        if (empty($audio)) {
            throw new \RuntimeException('Google Cloud returned empty audio data.');
        }
    }

    private function executeTestElevenLabs(array $data, string $text): void
    {
        $key = ! empty($data['elevenlabs_api_key']) ? trim($data['elevenlabs_api_key']) : config('services.elevenlabs.tts.key');
        $model = $data['elevenlabs_model_id'] ?? 'eleven_multilingual_v2';

        if (empty($key)) {
            throw new \RuntimeException('Please enter your ElevenLabs API Key first.');
        }

        $driver = new ElevenLabsTTSDriver($key, $model);
        $audio = $driver->speak($text, 'bn-BD', 'female', '21m00Tcm4TlvDq8ikWAM');

        if (empty($audio)) {
            throw new \RuntimeException('ElevenLabs returned empty audio data.');
        }
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $setting = UserTtsSetting::firstOrNew(['user_id' => Auth::id()]);
        $setting->default_engine = $data['default_engine'] ?? 'azure';
        $setting->azure_key = ! empty($data['azure_key']) ? trim($data['azure_key']) : null;
        $setting->azure_region = ! empty($data['azure_region']) ? trim($data['azure_region']) : 'southeastasia';
        $setting->google_api_key = ! empty($data['google_api_key']) ? trim($data['google_api_key']) : null;
        $setting->elevenlabs_api_key = ! empty($data['elevenlabs_api_key']) ? trim($data['elevenlabs_api_key']) : null;
        $setting->elevenlabs_model_id = $data['elevenlabs_model_id'] ?? 'eleven_multilingual_v2';
        $setting->save();

        Notification::make()
            ->title('TTS Settings Saved')
            ->body('Your custom voice credentials have been saved successfully.')
            ->success()
            ->send();
    }
}
