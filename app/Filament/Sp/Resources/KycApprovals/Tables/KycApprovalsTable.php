<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\KycApprovals\Tables;

use App\Enums\UserStatus;
use App\Filament\Sp\Resources\Customers\Actions\ApprovalAction;
use App\Filament\Sp\Resources\Customers\Actions\ImpersonateAction;
use App\Models\TariffPlan;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\HtmlString;
use LaraZeus\Tabler\Tabler;

final class KycApprovalsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', direction: 'desc')
            ->columns([
                TextColumn::make('id')
                    ->label('User ID')
                    ->prefix('#')
                    ->badge()
                    ->color('gray')
                    ->searchable()
                    ->copyable()
                    ->sortable(),

                TextColumn::make('user_photo')
                    ->label('Photo')
                    ->formatStateUsing(function ($state, User $record): HtmlString {
                        $url = $record->user_photo_url;
                        if (! $url) {
                            return new HtmlString('<div class="w-9 h-9 rounded-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center text-xs text-gray-500 font-bold">' . substr($record->name ?: 'U', 0, 1) . '</div>');
                        }

                        return new HtmlString("
                            <a href='{$url}' target='_blank' class='inline-block group relative' title='Applicant Photo'>
                                <img src='{$url}' class='w-9 h-9 object-cover rounded-full border border-gray-300 dark:border-gray-700 shadow-sm group-hover:scale-125 transition duration-150' />
                            </a>
                        ");
                    })
                    ->alignCenter(),

                TextColumn::make('username')
                    ->label('Identity')
                    ->prefix('@')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->copyable()
                    ->sortable(),

                TextColumn::make('name')
                    ->label('Customer Name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('company_name')
                    ->label('Company')
                    ->placeholder('Personal')
                    ->searchable(),

                TextColumn::make('phone')
                    ->label('Phone')
                    ->copyable()
                    ->searchable(),

                TextColumn::make('front_nid')
                    ->label('Front NID')
                    ->formatStateUsing(function ($state, User $record): HtmlString {
                        $url = $record->front_nid_url;
                        if (! $url) {
                            return new HtmlString('<span class="text-xs text-gray-400">None</span>');
                        }

                        return new HtmlString("
                            <a href='{$url}' target='_blank' class='inline-block group relative' title='Front NID (Click to view)'>
                                <img src='{$url}' class='w-12 h-9 object-cover rounded border border-gray-300 dark:border-gray-700 shadow-sm group-hover:scale-125 transition duration-150' />
                            </a>
                        ");
                    })
                    ->alignCenter(),

                TextColumn::make('back_nid')
                    ->label('Back NID')
                    ->formatStateUsing(function ($state, User $record): HtmlString {
                        $url = $record->back_nid_url;
                        if (! $url) {
                            return new HtmlString('<span class="text-xs text-gray-400">None</span>');
                        }

                        return new HtmlString("
                            <a href='{$url}' target='_blank' class='inline-block group relative' title='Back NID (Click to view)'>
                                <img src='{$url}' class='w-12 h-9 object-cover rounded border border-gray-300 dark:border-gray-700 shadow-sm group-hover:scale-125 transition duration-150' />
                            </a>
                        ");
                    })
                    ->alignCenter(),

                TextColumn::make('trade_license')
                    ->label('Trade License')
                    ->formatStateUsing(function ($state, User $record): HtmlString {
                        $url = $record->trade_license_url;
                        if (! $url) {
                            return new HtmlString('<span class="text-xs text-gray-400">-</span>');
                        }

                        $isPdf = str_ends_with(strtolower((string) $record->trade_license), '.pdf');
                        if ($isPdf) {
                            return new HtmlString("<a href='{$url}' target='_blank' class='inline-flex items-center gap-1 text-xs text-red-600 font-bold hover:underline'>📄 PDF</a>");
                        }

                        return new HtmlString("
                            <a href='{$url}' target='_blank' class='inline-block group relative' title='Trade License'>
                                <img src='{$url}' class='w-12 h-9 object-cover rounded border border-gray-300 dark:border-gray-700 shadow-sm group-hover:scale-125 transition duration-150' />
                            </a>
                        ");
                    })
                    ->alignCenter(),

                TextColumn::make('tariffPlan.name')
                    ->label('Tariff Plan')
                    ->badge()
                    ->color('info')
                    ->default('Default Plan'),

                TextColumn::make('status')
                    ->label('KYC Status')
                    ->badge()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Submitted At')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('KYC Status')
                    ->options(UserStatus::class),
            ])
            ->recordActions([
                Action::make('review_kyc')
                    ->label('Review & Approve')
                    ->icon(Tabler::ShieldCheck)
                    ->color(fn (User $record) => $record->status === UserStatus::Pending ? 'warning' : 'gray')
                    ->button()
                    ->modalHeading(fn (User $record) => "KYC Review: {$record->name} (@{$record->username})")
                    ->modalDescription('Verify applicant photo, National ID (NID), and Trade License before approving.')
                    ->modalWidth('5xl')
                    ->form(function (User $record) {
                        $photoUrl = $record->user_photo_url;
                        $frontUrl = $record->front_nid_url;
                        $backUrl = $record->back_nid_url;
                        $tradeUrl = $record->trade_license_url;

                        $photoHtml = $photoUrl
                            ? "<div class='text-center'><p class='text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1'>Applicant Photo (User Pic)</p><a href='{$photoUrl}' target='_blank' class='block rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700 shadow bg-black/5'><img src='{$photoUrl}' class='w-full max-h-56 object-contain mx-auto' /><span class='text-xs text-primary-500 hover:underline block py-1'>🔍 Open Full Photo</span></a></div>"
                            : "<div class='p-6 bg-gray-100 dark:bg-gray-800 rounded-lg text-center text-xs text-gray-400'>No Photo Uploaded</div>";

                        $frontHtml = $frontUrl
                            ? "<div class='text-center'><p class='text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1'>Front Side of NID</p><a href='{$frontUrl}' target='_blank' class='block rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700 shadow bg-black/5'><img src='{$frontUrl}' class='w-full max-h-56 object-contain mx-auto' /><span class='text-xs text-primary-500 hover:underline block py-1'>🔍 Open Full Front</span></a></div>"
                            : "<div class='p-6 bg-gray-100 dark:bg-gray-800 rounded-lg text-center text-xs text-gray-400'>No Front NID Uploaded</div>";

                        $backHtml = $backUrl
                            ? "<div class='text-center'><p class='text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1'>Back Side of NID</p><a href='{$backUrl}' target='_blank' class='block rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700 shadow bg-black/5'><img src='{$backUrl}' class='w-full max-h-56 object-contain mx-auto' /><span class='text-xs text-primary-500 hover:underline block py-1'>🔍 Open Full Back</span></a></div>"
                            : "<div class='p-6 bg-gray-100 dark:bg-gray-800 rounded-lg text-center text-xs text-gray-400'>No Back NID Uploaded</div>";

                        $tradeHtml = "";
                        if ($tradeUrl) {
                            $isPdf = str_ends_with(strtolower((string) $record->trade_license), '.pdf');
                            if ($isPdf) {
                                $tradeHtml = "<div class='text-center'><p class='text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1'>Trade License (PDF)</p><div class='p-6 bg-red-50 dark:bg-red-950/30 border border-red-200 dark:border-red-900 rounded-lg flex flex-col items-center justify-center gap-2'><span class='text-3xl'>📄</span><a href='{$tradeUrl}' target='_blank' class='bg-red-600 text-white text-xs px-3 py-1.5 rounded shadow font-medium'>Open Trade License PDF</a></div></div>";
                            } else {
                                $tradeHtml = "<div class='text-center'><p class='text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1'>Trade License (Image)</p><a href='{$tradeUrl}' target='_blank' class='block rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700 shadow bg-black/5'><img src='{$tradeUrl}' class='w-full max-h-56 object-contain mx-auto' /><span class='text-xs text-primary-500 hover:underline block py-1'>🔍 Open Full Trade License</span></a></div>";
                            }
                        } else {
                            $tradeHtml = "<div class='p-6 bg-gray-100 dark:bg-gray-800 rounded-lg text-center text-xs text-gray-400'><p class='font-semibold mb-1'>Trade License</p>Not Provided (Personal Account)</div>";
                        }

                        return [
                            \Filament\Forms\Components\Placeholder::make('customer_summary')
                                ->label('Applicant Summary')
                                ->content(new HtmlString("
                                    <div class='grid grid-cols-2 md:grid-cols-4 gap-3 p-3 bg-gray-50 dark:bg-gray-800/60 rounded-lg text-xs'>
                                        <div><span class='text-gray-500 block'>Full Name:</span><strong>{$record->name}</strong></div>
                                        <div><span class='text-gray-500 block'>Username:</span><strong>@{$record->username}</strong></div>
                                        <div><span class='text-gray-500 block'>Phone:</span><strong>{$record->phone}</strong></div>
                                        <div><span class='text-gray-500 block'>Email:</span><strong>{$record->email}</strong></div>
                                        <div><span class='text-gray-500 block'>Company:</span><strong>" . ($record->company_name ?: 'Personal / Individual') . "</strong></div>
                                        <div><span class='text-gray-500 block'>Registration:</span><strong>" . $record->created_at?->format('d M Y, h:i A') . "</strong></div>
                                        <div><span class='text-gray-500 block'>Current Status:</span><span class='font-bold uppercase text-warning-500'>{$record->status->value}</span></div>
                                    </div>
                                ")),

                            \Filament\Forms\Components\Placeholder::make('nid_documents')
                                ->label('Uploaded KYC Documents')
                                ->content(new HtmlString("
                                    <div class='grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-2'>
                                        {$photoHtml}
                                        {$frontHtml}
                                        {$backHtml}
                                        {$tradeHtml}
                                    </div>
                                ")),

                            Select::make('tariff_plan_id')
                                ->label('Assign Tariff Plan (Pulse Rate & Duration)')
                                ->options(function () {
                                    $spId = auth()->id();
                                    return TariffPlan::where('enabled', true)
                                        ->where(fn ($q) => $q->whereNull('user_id')->orWhere('user_id', $spId))
                                        ->get()
                                        ->mapWithKeys(fn ($p) => [$p->id => "{$p->name} (৳{$p->selling_rate} / {$p->pulse_duration}s)"]);
                                })
                                ->default($record->tariff_plan_id ?: TariffPlan::where('enabled', true)->where('is_default', true)->value('id'))
                                ->helperText('The customer will be billed according to this rate card once approved.')
                                ->required(),
                        ];
                    })
                    ->modalSubmitActionLabel('Approve Account 🎉')
                    ->action(function (User $record, array $data): void {
                        if (! empty($data['tariff_plan_id'])) {
                            $plan = TariffPlan::find($data['tariff_plan_id']);
                            if ($plan) {
                                $record->update([
                                    'tariff_plan_id' => $plan->id,
                                    'pulse_rate' => $plan->selling_rate,
                                    'pulse_duration' => $plan->pulse_duration,
                                ]);
                            }
                        }

                        ApprovalAction::approveCustomer($record);
                    }),

                Action::make('reject_kyc')
                    ->label('Reject')
                    ->icon(Tabler::CircleX)
                    ->color('danger')
                    ->button()
                    ->outlined()
                    ->modalHeading(fn (User $record) => "Reject KYC: {$record->name}")
                    ->modalDescription('Specify why this customer registration / KYC is rejected so they can correct it.')
                    ->form([
                        Textarea::make('rejection_reason')
                            ->label('Reason for Rejection')
                            ->placeholder('e.g. NID image is blurry, user photo is unclear, or Trade License is invalid.')
                            ->rows(3)
                            ->required(),
                    ])
                    ->action(function (User $record, array $data): void {
                        $reason = $data['rejection_reason'] ?? 'Documents did not meet verification criteria.';
                        $record->update(['status' => UserStatus::Rejected]);

                        $sp = auth()->user();
                        $brand = $sp?->brand_name ?: $sp?->company_name ?: $sp?->name ?: 'Service Provider';

                        Notification::make()
                            ->title('KYC Verification Rejected')
                            ->body("Your KYC verification under {$brand} was rejected. Reason: {$reason}")
                            ->danger()
                            ->sendToDatabase($record);

                        // Send SMS if gateway active
                        if ($sp && $sp->is_sms_gateway_active && ! empty($record->phone)) {
                            app(\App\Services\ResellerNotificationService::class)->sendSms(
                                $sp,
                                (string) $record->phone,
                                "Hello {$record->name}, your account verification under {$brand} was not approved. Reason: {$reason}. Please contact support."
                            );
                        }

                        Notification::make()
                            ->title('Customer KYC Rejected')
                            ->body("{$record->name} has been rejected.")
                            ->warning()
                            ->send();
                    })
                    ->visible(fn (User $record) => $record->status !== UserStatus::Rejected),

                ActionGroup::make([
                    ImpersonateAction::make('/sp/kyc-approvals', 'impersonate_kyc'),
                    ViewAction::make()->label('View Full Profile'),
                    EditAction::make()->label('Edit Details'),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('bulk_approve_kyc')
                        ->label('Bulk Approve Selected')
                        ->icon(Tabler::CircleCheck)
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(function (Collection $records): void {
                            foreach ($records as $record) {
                                ApprovalAction::approveCustomer($record);
                            }
                        }),

                    BulkAction::make('bulk_reject_kyc')
                        ->label('Bulk Reject Selected')
                        ->icon(Tabler::CircleX)
                        ->color('danger')
                        ->requiresConfirmation()
                        ->action(function (Collection $records): void {
                            foreach ($records as $record) {
                                $record->update(['status' => UserStatus::Rejected]);
                            }

                            Notification::make()
                                ->title('Selected Accounts Rejected')
                                ->warning()
                                ->send();
                        }),
                ]),
            ]);
    }
}
