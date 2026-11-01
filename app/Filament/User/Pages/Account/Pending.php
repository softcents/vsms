<?php

declare(strict_types=1);

namespace App\Filament\User\Pages\Account;

use Filament\Panel;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;

final class Pending extends Page
{
    public static function getSlug(?Panel $panel = null): string
    {
        return 'account/pending';
    }

    public function getTitle(): string
    {
        return __('Account Pending Approval');
    }

    public function getHeading(): string
    {
        return __('Your account is pending approval');
    }

    public function getSubheading(): string|Htmlable
    {
        $user = auth()->user();
        $reseller = $user?->parent ?: (app()->bound('tenant_reseller') ? app('tenant_reseller') : null);

        if ($reseller) {
            $brand = $reseller->brand_name ?: $reseller->company_name ?: $reseller->name;
            $phone = $reseller->support_phone ?: $reseller->phone;
            $helpline = $phone ? " For faster verification, contact helpline: <strong>{$phone}</strong>." : '';

            return new HtmlString("Thank you for registering with <strong>{$brand}</strong>. Your account and NID documents are currently under review by your provider.{$helpline}");
        }

        return __('Thank you for registering. Your account is currently under review. We will notify you once it has been approved.');
    }
}
