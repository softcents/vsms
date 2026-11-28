<?php

declare(strict_types=1);

namespace App\Actions;

use App\Enums\CallInterface;
use App\Enums\CallStatus;
use App\Enums\CallType;
use App\Enums\CampaignApproval;
use App\Enums\CampaignStatus;
use App\Enums\TransactionType;
use App\Exceptions\BusinessException;
use App\Models\Audio;
use App\Models\Call;
use App\Models\Campaign;
use App\Models\Group;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Throwable;

final class CreateNewCampaign
{
    /**
     * Create a new campaign, validate recipients, reserve balance, and generate call records.
     *
     * @throws Throwable
     */
    public function handle(User $user, array $input, CallInterface $interface = CallInterface::Web): Campaign
    {
        $phoneNumbers = $this->extractPhoneNumbers($input, $user);

        if (empty($phoneNumbers)) {
            throw new BusinessException('কোনো বৈধ মোবাইল নম্বর পাওয়া যায়নি। অনুগ্রহ করে সঠিক ১১-ডিজিটের বাংলাদেশি মোবাইল নম্বর দিন (যেমন: 01XXXXXXXXX)।');
        }

        $timing = $input['send_timing'] ?? 'now';
        $scheduledAt = null;
        if ($timing === 'schedule' && ! empty($input['scheduled_at'])) {
            $scheduledAt = $input['scheduled_at'];
        }

        $campaign = DB::transaction(function () use ($user, $input, $phoneNumbers, $scheduledAt, $interface): Campaign {
            $audio = Audio::where('user_id', $user->id)->find($input['audio_id']);
            if (! $audio) {
                // Check if audio exists in database
                $audio = Audio::find($input['audio_id']);
            }

            if (! $audio) {
                throw new BusinessException('নির্বাচিত অডিও ফাইলটি পাওয়া যায়নি।');
            }

            $costPerCall = (float) $audio->cost;
            $contactsCount = count($phoneNumbers);
            $totalCost = round($costPerCall * $contactsCount, 4);

            $lockedUser = User::whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $lockedUser->hasEnoughBalance($totalCost)) {
                throw new BusinessException(sprintf(
                    'পর্যাপ্ত ব্যালেন্স নেই। মোট প্রয়োজন: ৳%s (%d টি নম্বর × ৳%s), কিন্তু আপনার বর্তমান ব্যালেন্স: ৳%s',
                    number_format($totalCost, 2),
                    $contactsCount,
                    number_format($costPerCall, 2),
                    number_format((float) $lockedUser->balance, 2)
                ));
            }

            $campaignData = [
                'user_id' => $lockedUser->id,
                'caller_id' => $input['caller_id'],
                'audio_id' => $audio->id,
                'group_id' => ($input['source'] ?? '') === 'group' ? ($input['group_id'] ?? null) : null,
                'title' => $input['title'],
                'description' => $input['description'] ?? null,
                'file_path' => ($input['source'] ?? '') === 'file' ? ($input['file_path'] ?? null) : null,
                'scheduled_at' => $scheduledAt,
                'status' => CampaignStatus::Pending,
                'approval' => ($lockedUser->auto_approve_campaigns || ($lockedUser->parent?->auto_approve_campaigns ?? false))
                    ? CampaignApproval::Approved
                    : CampaignApproval::Pending,
            ];

            /** @var Campaign $campaign */
            $campaign = $lockedUser->campaigns()->create($campaignData);

            $lockedUser->decrement('balance', $totalCost);

            $campaign->transactions()->create([
                'user_id' => $lockedUser->id,
                'type' => TransactionType::Debit,
                'amount' => $totalCost,
                'balance_before' => $lockedUser->balance + $totalCost,
                'balance_after' => $lockedUser->balance,
                'currency' => 'BDT',
                'description' => "Reserved balance for campaign #{$campaign->id} ({$contactsCount} calls)",
            ]);

            $now = now();
            $chunks = array_chunk($phoneNumbers, 1000);
            foreach ($chunks as $chunk) {
                $payload = [];
                foreach ($chunk as $phone) {
                    $payload[] = [
                        'user_id' => $campaign->user_id,
                        'campaign_id' => $campaign->id,
                        'caller_id' => $campaign->caller_id,
                        'audio_id' => $campaign->audio_id,
                        'contact_id' => null,
                        'phone_number' => $phone,
                        'status' => CallStatus::Pending,
                        'type' => CallType::Marketing,
                        'interface' => $interface,
                        'scheduled_at' => $campaign->scheduled_at,
                        'cost' => $costPerCall,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
                Call::insert($payload);
            }

            return $campaign;
        });

        // Instant launch and dispatch for immediate campaigns
        if (empty($campaign->scheduled_at) || $campaign->scheduled_at <= now()) {
            try {
                \Illuminate\Support\Facades\Artisan::call('campaign:launch');
                \Illuminate\Support\Facades\Artisan::call('calls:dispatch');
            } catch (Throwable) {
                // Background scheduler will pick it up
            }
        }

        return $campaign;
    }

    /**
     * Parse and clean phone numbers based on selected input source.
     */
    private function extractPhoneNumbers(array $input, User $user): array
    {
        $source = $input['source'] ?? 'manual';
        $numbers = [];

        if ($source === 'manual') {
            $raw = (string) ($input['phone_numbers'] ?? '');
            $tokens = preg_split('/[\r\n,;\s]+/', $raw, -1, PREG_SPLIT_NO_EMPTY);
            foreach ($tokens as $token) {
                $num = $this->sanitizePhoneNumber($token);
                if ($num) {
                    $numbers[] = $num;
                }
            }
        } elseif ($source === 'file') {
            $file = $input['file_path'] ?? null;
            if ($file) {
                $disk = Storage::disk('public');
                $fullPath = $disk->exists($file) ? $disk->path($file) : Storage::path($file);

                if (file_exists($fullPath)) {
                    $ext = mb_strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));

                    if (in_array($ext, ['xlsx', 'xls', 'csv'], true)) {
                        try {
                            $sheets = Excel::toArray([], $fullPath);
                            foreach ($sheets as $rows) {
                                foreach ($rows as $row) {
                                    if (is_array($row)) {
                                        foreach ($row as $cell) {
                                            $num = $this->sanitizePhoneNumber((string) $cell);
                                            if ($num) {
                                                $numbers[] = $num;
                                            }
                                        }
                                    }
                                }
                            }
                        } catch (Throwable) {
                            // Fallback to text parsing
                        }
                    }

                    if (empty($numbers)) {
                        $content = file_get_contents($fullPath);
                        $tokens = preg_split('/[\r\n,;\s\t]+/', (string) $content, -1, PREG_SPLIT_NO_EMPTY);
                        foreach ($tokens as $token) {
                            $num = $this->sanitizePhoneNumber($token);
                            if ($num) {
                                $numbers[] = $num;
                            }
                        }
                    }
                }
            }
        } elseif ($source === 'group') {
            $groupId = $input['group_id'] ?? null;
            if ($groupId) {
                $group = Group::where('user_id', $user->id)->find($groupId);
                if ($group) {
                    $groupNumbers = $group->contacts()->pluck('phone_number')->toArray();
                    foreach ($groupNumbers as $gn) {
                        $num = $this->sanitizePhoneNumber((string) $gn);
                        if ($num) {
                            $numbers[] = $num;
                        }
                    }
                }
            }
        }

        return array_values(array_unique($numbers));
    }

    /**
     * Sanitize and format phone number to 11-digit Bangladesh national standard (01XXXXXXXXX).
     */
    private function sanitizePhoneNumber(string $number): ?string
    {
        $clean = preg_replace('/[^0-9]/', '', $number);

        if (str_starts_with($clean, '880') && mb_strlen($clean) === 13) {
            $clean = mb_substr($clean, 2);
        }

        if (mb_strlen($clean) === 11 && str_starts_with($clean, '01')) {
            return $clean;
        }

        return null;
    }
}
