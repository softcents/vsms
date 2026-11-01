<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Customers\Tables;

use App\Filament\Sp\Resources\Customers\Actions\ApprovalAction;
use App\Filament\Sp\Resources\Customers\Actions\AssignSenderIdsAction;
use App\Filament\Sp\Resources\Customers\Actions\ImpersonateAction;
use App\Filament\Sp\Resources\Customers\Actions\TransferBalanceAction;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;
use LaraZeus\Tabler\Tabler;

final class CustomersTable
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
                TextColumn::make('username')
                    ->label('User Name (Identity)')
                    ->prefix('@')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->copyable()
                    ->sortable(),
                TextColumn::make('name')
                    ->label('Full Name')
                    ->description(fn (\App\Models\User $record) => $record->company_name ?: null)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('type')
                    ->label('Role')
                    ->badge()
                    ->sortable(),
                TextColumn::make('company_name')
                    ->label('Company')
                    ->placeholder('Personal / Individual')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('phone')
                    ->label('Phone Number')
                    ->searchable(),
                TextColumn::make('balance')
                    ->label('Balance')
                    ->sortable()
                    ->money('BDT')
                    ->alignCenter()
                    ->badge()
                    ->color('success'),
                TextColumn::make('tariffPlan.name')
                    ->label('Tariff Plan')
                    ->badge()
                    ->color('info')
                    ->default('Standard Plan'),
                TextColumn::make('callers_count')
                    ->label('Caller IDs')
                    ->counts('callers')
                    ->badge()
                    ->color('primary')
                    ->alignCenter()
                    ->sortable(),
                TextColumn::make('effective_pulse_rate')
                    ->label('Call Rate')
                    ->formatStateUsing(fn ($record) => "BDT " . number_format((float) $record->effective_pulse_rate, 4) . " / {$record->effective_pulse_duration}s"),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Registered At')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Account Status')
                    ->options(\App\Enums\UserStatus::class),
                TrashedFilter::make(),
            ])
            ->recordActions([
                \Filament\Actions\Action::make('review_kyc_docs')
                    ->label('Review KYC')
                    ->icon(Tabler::Id)
                    ->color('warning')
                    ->button()
                    ->modalHeading(fn (\App\Models\User $record) => "KYC Documents: {$record->name} (@{$record->username})")
                    ->modalDescription('Verify the customer\'s uploaded National ID (NID) cards.')
                    ->modalWidth('4xl')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Close')
                    ->form(function (\App\Models\User $record) {
                        $frontUrl = $record->front_nid_url;
                        $backUrl = $record->back_nid_url;

                        $frontHtml = $frontUrl
                            ? "<div class='text-center'><p class='text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1'>Front Side of NID</p><a href='{$frontUrl}' target='_blank' class='block rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700 shadow bg-black/5'><img src='{$frontUrl}' class='w-full max-h-72 object-contain mx-auto' /><span class='text-xs text-primary-500 hover:underline block py-1'>🔍 Open Full Resolution</span></a></div>"
                            : "<div class='p-6 bg-gray-100 dark:bg-gray-800 rounded-lg text-center text-sm text-gray-400'>No Front NID Uploaded</div>";

                        $backHtml = $backUrl
                            ? "<div class='text-center'><p class='text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1'>Back Side of NID</p><a href='{$backUrl}' target='_blank' class='block rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700 shadow bg-black/5'><img src='{$backUrl}' class='w-full max-h-72 object-contain mx-auto' /><span class='text-xs text-primary-500 hover:underline block py-1'>🔍 Open Full Resolution</span></a></div>"
                            : "<div class='p-6 bg-gray-100 dark:bg-gray-800 rounded-lg text-center text-sm text-gray-400'>No Back NID Uploaded</div>";

                        return [
                            \Filament\Forms\Components\Placeholder::make('nid_preview')
                                ->label('')
                                ->content(new \Illuminate\Support\HtmlString("
                                    <div class='grid grid-cols-1 md:grid-cols-2 gap-4'>
                                        {$frontHtml}
                                        {$backHtml}
                                    </div>
                                ")),
                        ];
                    })
                    ->visible(fn (\App\Models\User $record) => ! empty($record->front_nid) || ! empty($record->back_nid) || $record->status === \App\Enums\UserStatus::Pending),
                ApprovalAction::getQuickApproveAction(),
                ApprovalAction::make(),
                ImpersonateAction::make()->button()->size('sm'),
                TransferBalanceAction::make(),
                \Filament\Actions\Action::make('send_message')
                    ->label('Message')
                    ->icon(\LaraZeus\Tabler\Tabler::Send)
                    ->color('info')
                    ->modalHeading(fn (\App\Models\User $record) => "Send In-App Notification to {$record->name}")
                    ->modalDescription('The client will receive an immediate notification alert on their portal top bar.')
                    ->schema([
                        \Filament\Forms\Components\TextInput::make('title')
                            ->label('Notification Title / Subject')
                            ->placeholder('e.g. Account balance update or Voice campaign notice')
                            ->required(),
                        \Filament\Forms\Components\Select::make('type')
                            ->label('Notification Style')
                            ->options([
                                'info' => 'Information (Blue)',
                                'success' => 'Success / Payment (Green)',
                                'warning' => 'Important Warning (Amber)',
                                'danger' => 'Critical / Urgent (Red)',
                            ])
                            ->default('info')
                            ->required(),
                        \Filament\Forms\Components\Textarea::make('message')
                            ->label('Message Body')
                            ->placeholder('Type message text...')
                            ->rows(4)
                            ->required(),
                    ])
                    ->action(function (array $data, \App\Models\User $record) {
                        $sp = auth()->user();
                        $notif = \Filament\Notifications\Notification::make()
                            ->title($data['title'])
                            ->body("From {$sp->name}: " . $data['message']);

                        match ($data['type']) {
                            'success' => $notif->success(),
                            'warning' => $notif->warning(),
                            'danger' => $notif->danger(),
                            default => $notif->info(),
                        };

                        $notif->sendToDatabase($record);

                        \Filament\Notifications\Notification::make()
                            ->title('Notification Sent')
                            ->body("Message delivered to {$record->name} successfully.")
                            ->success()
                            ->send();
                    }),
                \Filament\Actions\Action::make('assign_tariff_plan')
                    ->label('Assign Tariff')
                    ->icon(Tabler::ReceiptTax)
                    ->color('info')
                    ->modalHeading('Assign Tariff Plan to Customer')
                    ->modalDescription('Assign a predefined rate card to this client. Their pulse rate and duration will be updated automatically.')
                    ->form([
                        \Filament\Forms\Components\Select::make('tariff_plan_id')
                            ->label('Select Tariff Plan')
                            ->relationship('tariffPlan', 'name', modifyQueryUsing: function ($query) {
                                $spId = auth()->id();
                                return $query->where('enabled', true)
                                    ->where(fn ($q) => $q->whereNull('user_id')->orWhere('user_id', $spId));
                            })
                            ->getOptionLabelFromRecordUsing(fn ($record): string => "{$record->name} (৳{$record->selling_rate} / {$record->pulse_duration}s)")
                            ->preload()
                            ->searchable()
                            ->required(),
                    ])
                    ->action(function (\App\Models\User $record, array $data): void {
                        $plan = \App\Models\TariffPlan::find($data['tariff_plan_id']);
                        if ($plan) {
                            $record->update([
                                'tariff_plan_id' => $plan->id,
                                'pulse_rate' => $plan->selling_rate,
                                'pulse_duration' => $plan->pulse_duration,
                            ]);
                            \Filament\Notifications\Notification::make()
                                ->title('Tariff Plan Assigned')
                                ->body("Assigned {$plan->name} (৳{$plan->selling_rate}/{$plan->pulse_duration}s) to {$record->name}.")
                                ->success()
                                ->send();
                        }
                    }),
                ActionGroup::make([
                    ImpersonateAction::make('/sp/customers', 'impersonate_menu'),
                    ViewAction::make()->label('View Details'),
                    EditAction::make()->label('Edit Account'),
                    \Filament\Actions\Action::make('toggle_reseller_role')
                        ->label(fn (\App\Models\User $record): string => $record->isSp() ? 'Change to Customer' : 'Make Sub-Reseller (SSP)')
                        ->icon(fn (\App\Models\User $record) => $record->isSp() ? Tabler::User : Tabler::GitBranch)
                        ->color(fn (\App\Models\User $record): string => $record->isSp() ? 'gray' : 'primary')
                        ->requiresConfirmation()
                        ->modalHeading(fn (\App\Models\User $record): string => $record->isSp()
                            ? "Change {$record->name} (@{$record->username}) to Regular Customer?"
                            : "Promote {$record->name} (@{$record->username}) to Sub-Reseller (SSP)?")
                        ->modalDescription(fn (\App\Models\User $record): string => $record->isSp()
                            ? 'This user will switch back to a regular customer account.'
                            : 'This user will receive the Sub-Reseller (SSP) role, gain access to the Reseller Portal (/sp), white-label branding, custom domain, and will be able to create and approve their own customers and sub-resellers.')
                        ->action(function (\App\Models\User $record): void {
                            $newType = $record->isSp() ? \App\Enums\UserType::User : \App\Enums\UserType::Ssp;
                            $record->update(['type' => $newType]);

                            \Filament\Notifications\Notification::make()
                                ->title($newType === \App\Enums\UserType::Ssp ? 'Promoted to Sub-Reseller (SSP)' : 'Changed to Customer')
                                ->body("{$record->name} (@{$record->username}) is now a " . ($newType === \App\Enums\UserType::Ssp ? 'Sub-Reseller (SSP).' : 'Regular Customer.'))
                                ->success()
                                ->send();
                        }),
                    DeleteAction::make(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('bulk_approve')
                        ->label('Approve Selected')
                        ->icon(Tabler::CircleCheck)
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(function (Collection $records): void {
                            foreach ($records as $record) {
                                ApprovalAction::approveCustomer($record);
                            }
                        }),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
