<?php

declare(strict_types=1);

namespace App\Filament\User\Pages\Affiliate;

use App\Models\AffiliateCommission;
use App\Models\AffiliatePayout;
use App\Models\User;
use App\Services\AffiliateService;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use LaraZeus\Tabler\Tabler;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Throwable;
use UnitEnum;

final class AffiliateProgram extends Page
{
    use WithPagination;

    #[Url]
    public string $active_tab = 'referrals'; // referrals, commissions, payouts

    public string $transfer_amount = '';

    public string $cashout_amount = '';

    public string $cashout_method = 'bkash'; // bkash, nagad, rocket, bank

    public string $cashout_account = '';

    protected static string|BackedEnum|null $navigationIcon = Tabler::Gift;

    protected static string|UnitEnum|null $navigationGroup = \App\Enums\UserNavigationGroup::Finance;

    protected static ?string $navigationLabel = 'Affiliate Program';

    protected static ?int $navigationSort = 4;

    protected static ?string $title = 'Affiliate & Referral Partner Program';

    protected static ?string $slug = 'affiliate';

    protected string $view = 'filament.user.pages.affiliate.affiliate-program';

    public function mount(): void
    {
        $user = Auth::user();
        if ($user) {
            $user->getOrCreateReferralCode();
        }
    }

    public function transferToBalance(): void
    {
        $amount = (float) $this->transfer_amount;
        $user = Auth::user();

        if ($amount <= 0) {
            Notification::make()->title('Invalid Amount')->body('Please enter a valid amount greater than 0.')->danger()->send();

            return;
        }

        if ((float) $user->affiliate_balance < $amount) {
            Notification::make()->title('Insufficient Balance')->body('You do not have enough affiliate balance for this transfer.')->danger()->send();

            return;
        }

        try {
            $service = app(AffiliateService::class);
            $service->transferToMainBalance($user, $amount);

            $this->transfer_amount = '';
            Notification::make()
                ->title('Transfer Successful!')
                ->body("৳{$amount} has been successfully transferred to your Voice/SMS account balance.")
                ->success()
                ->send();
        } catch (Throwable $e) {
            Notification::make()->title('Transfer Failed')->body($e->getMessage())->danger()->send();
        }
    }

    public function requestCashout(): void
    {
        $amount = (float) $this->cashout_amount;
        $user = Auth::user();

        if ($amount < AffiliateService::MINIMUM_CASHOUT_AMOUNT) {
            Notification::make()
                ->title('Minimum Amount Required')
                ->body('Minimum withdrawal amount is ৳'.AffiliateService::MINIMUM_CASHOUT_AMOUNT)
                ->danger()
                ->send();

            return;
        }

        if ((float) $user->affiliate_balance < $amount) {
            Notification::make()->title('Insufficient Balance')->body('You do not have enough affiliate balance for this cashout.')->danger()->send();

            return;
        }

        if (empty(mb_trim($this->cashout_account))) {
            Notification::make()->title('Account Info Required')->body('Please provide your wallet number or bank account details.')->danger()->send();

            return;
        }

        try {
            $service = app(AffiliateService::class);
            $service->requestCashout($user, $amount, $this->cashout_method, mb_trim($this->cashout_account));

            $this->cashout_amount = '';
            $this->cashout_account = '';
            Notification::make()
                ->title('Payout Request Submitted!')
                ->body("Your cashout request for ৳{$amount} via ".mb_strtoupper($this->cashout_method).' has been submitted for admin approval.')
                ->success()
                ->send();
        } catch (Throwable $e) {
            Notification::make()->title('Cashout Failed')->body($e->getMessage())->danger()->send();
        }
    }

    public function getSummaryProperty(): array
    {
        $user = Auth::user();
        $totalCommissions = AffiliateCommission::where('affiliate_id', $user->id)->sum('commission_amount');
        $totalReferrals = User::where('referred_by', $user->id)->count();
        $totalReferredDeposits = AffiliateCommission::where('affiliate_id', $user->id)->sum('deposit_amount');
        $rate = (float) ($user->affiliate_commission_rate ?: AffiliateService::DEFAULT_COMMISSION_RATE);

        return [
            'available_balance' => (float) ($user->affiliate_balance ?? 0.0),
            'total_commissions' => (float) $totalCommissions,
            'total_referrals' => $totalReferrals,
            'total_deposits' => (float) $totalReferredDeposits,
            'commission_rate' => $rate,
            'referral_code' => $user->referral_code,
            'referral_link' => $user->referral_link,
        ];
    }

    public function getReferralsProperty(): LengthAwarePaginator
    {
        return User::where('referred_by', Auth::id())
            ->withCount(['deposits' => fn ($q) => $q->where('status', 'completed')])
            ->withSum(['deposits' => fn ($q) => $q->where('status', 'completed')], 'amount')
            ->orderByDesc('id')
            ->paginate(15, ['*'], 'referralsPage');
    }

    public function getCommissionsProperty(): LengthAwarePaginator
    {
        return AffiliateCommission::where('affiliate_id', Auth::id())
            ->with(['referred', 'deposit'])
            ->orderByDesc('id')
            ->paginate(15, ['*'], 'commissionsPage');
    }

    public function getPayoutsProperty(): LengthAwarePaginator
    {
        return AffiliatePayout::where('user_id', Auth::id())
            ->orderByDesc('id')
            ->paginate(15, ['*'], 'payoutsPage');
    }

    protected function getViewData(): array
    {
        return [
            'summary' => $this->getSummaryProperty(),
            'referrals' => $this->getReferralsProperty(),
            'commissions' => $this->getCommissionsProperty(),
            'payouts' => $this->getPayoutsProperty(),
            'active_tab' => $this->active_tab,
        ];
    }
}
