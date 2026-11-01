<?php

declare(strict_types=1);

namespace App\Filament\User\Pages\Tools;

use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use LaraZeus\Tabler\Tabler;
use Symfony\Component\HttpFoundation\StreamedResponse;
use UnitEnum;

class NumberScrubber extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Tabler::DeviceMobileMessage;

    protected static string|UnitEnum|null $navigationGroup = \App\Enums\UserNavigationGroup::Audience;

    protected static ?string $navigationLabel = 'Number Scrubber';

    protected static ?int $navigationSort = 3;

    protected static ?string $title = 'Telecom Smart Number Scrubber & Cost Estimator';

    protected static ?string $slug = 'tools/number-scrubber';

    protected string $view = 'filament.tools.number-scrubber';

    public string $raw_input = '';

    public int $audio_duration = 28; // seconds

    public int $pulse_duration = 10; // seconds

    public float $pulse_rate = 0.25; // BDT

    public array $scrubbed = [];

    public bool $has_scrubbed = false;

    public function mount(): void
    {
        $user = Auth::user();
        if ($user) {
            $this->pulse_duration = max(1, (int) ($user->effective_pulse_duration ?? 10));
            $this->pulse_rate = (float) ($user->effective_pulse_rate ?? 0.25);
        }
    }

    public function scrubNumbers(): void
    {
        $raw = trim($this->raw_input);
        if (empty($raw)) {
            Notification::make()->title('Please paste or type numbers to scrub.')->warning()->send();
            return;
        }

        // Split by newlines, commas, semicolons, tabs, spaces
        $tokens = preg_split('/[\r\n,;\t\s]+/', $raw, -1, PREG_SPLIT_NO_EMPTY);
        $totalRaw = count($tokens);

        $validUnique = [];
        $duplicatesCount = 0;
        $invalidTokens = [];

        $operators = [
            'gp' => [],
            'robi' => [],
            'bl' => [],
            'teletalk' => [],
            'airtel' => [],
        ];

        $seen = [];

        foreach ($tokens as $token) {
            $clean = \App\Support\PhoneHelper::normalize((string) $token, 'local');

            if ($clean !== null) {
                $opKey = \App\Support\PhoneHelper::getOperator($clean);

                if ($opKey !== null) {
                    if (isset($seen[$clean])) {
                        $duplicatesCount++;
                    } else {
                        $seen[$clean] = true;
                        $validUnique[] = $clean;
                        $operators[$opKey][] = $clean;
                    }
                    continue;
                }
            }

            $invalidTokens[] = $token;
        }

        $validCount = count($validUnique);
        $pulsesPerCall = max(1, (int) ceil($this->audio_duration / max(1, $this->pulse_duration)));
        $costPerCall = round($pulsesPerCall * $this->pulse_rate, 4);
        $totalEstimatedCost = round($validCount * $costPerCall, 2);
        $cost75Asr = round($totalEstimatedCost * 0.75, 2);
        $cost50Asr = round($totalEstimatedCost * 0.50, 2);

        $userBalance = (float) (Auth::user()->balance ?? 0.0);
        $balanceDiff = round($userBalance - $totalEstimatedCost, 2);

        $this->scrubbed = [
            'total_raw' => $totalRaw,
            'valid_count' => $validCount,
            'duplicate_count' => $duplicatesCount,
            'invalid_count' => count($invalidTokens),
            'valid_numbers' => $validUnique,
            'invalid_numbers' => $invalidTokens,
            'operators' => [
                'gp' => ['name' => 'Grameenphone (017/013)', 'count' => count($operators['gp']), 'numbers' => $operators['gp'], 'color' => 'bg-sky-500 text-white'],
                'robi' => ['name' => 'Robi (018)', 'count' => count($operators['robi']), 'numbers' => $operators['robi'], 'color' => 'bg-rose-500 text-white'],
                'bl' => ['name' => 'Banglalink (019/014)', 'count' => count($operators['bl']), 'numbers' => $operators['bl'], 'color' => 'bg-amber-500 text-white'],
                'teletalk' => ['name' => 'Teletalk (015)', 'count' => count($operators['teletalk']), 'numbers' => $operators['teletalk'], 'color' => 'bg-emerald-500 text-white'],
                'airtel' => ['name' => 'Airtel (016)', 'count' => count($operators['airtel']), 'numbers' => $operators['airtel'], 'color' => 'bg-red-600 text-white'],
            ],
            'cost_calc' => [
                'audio_duration' => $this->audio_duration,
                'pulse_duration' => $this->pulse_duration,
                'pulses_per_call' => $pulsesPerCall,
                'pulse_rate' => $this->pulse_rate,
                'cost_per_call' => $costPerCall,
                'total_cost_100' => $totalEstimatedCost,
                'total_cost_75' => $cost75Asr,
                'total_cost_50' => $cost50Asr,
                'user_balance' => $userBalance,
                'balance_sufficient' => $balanceDiff >= 0,
                'balance_diff' => $balanceDiff,
            ],
        ];

        $this->has_scrubbed = true;

        Notification::make()
            ->title('Numbers Scrubbed Successfully!')
            ->body("Filtered {$validCount} unique valid numbers from {$totalRaw} raw inputs ({$duplicatesCount} duplicates removed).")
            ->success()
            ->send();
    }

    public function downloadCleanAll(): ?StreamedResponse
    {
        if (empty($this->scrubbed['valid_numbers'])) {
            return null;
        }

        $numbers = $this->scrubbed['valid_numbers'];
        $fileName = 'clean_numbers_all_' . date('Ymd_His') . '.txt';

        return response()->streamDownload(function () use ($numbers) {
            echo implode("\n", $numbers);
        }, $fileName, ['Content-Type' => 'text/plain']);
    }

    public function downloadOperator(string $opKey): ?StreamedResponse
    {
        if (empty($this->scrubbed['operators'][$opKey]['numbers'])) {
            return null;
        }

        $numbers = $this->scrubbed['operators'][$opKey]['numbers'];
        $fileName = "clean_{$opKey}_numbers_" . date('Ymd_His') . '.txt';

        return response()->streamDownload(function () use ($numbers) {
            echo implode("\n", $numbers);
        }, $fileName, ['Content-Type' => 'text/plain']);
    }

    public function downloadInvalid(): ?StreamedResponse
    {
        if (empty($this->scrubbed['invalid_numbers'])) {
            return null;
        }

        $numbers = $this->scrubbed['invalid_numbers'];
        $fileName = 'invalid_numbers_' . date('Ymd_His') . '.txt';

        return response()->streamDownload(function () use ($numbers) {
            echo implode("\n", $numbers);
        }, $fileName, ['Content-Type' => 'text/plain']);
    }

    public function clearScrubber(): void
    {
        $this->raw_input = '';
        $this->scrubbed = [];
        $this->has_scrubbed = false;
    }
}
