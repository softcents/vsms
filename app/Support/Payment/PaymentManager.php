<?php

declare(strict_types=1);

namespace App\Support\Payment;

use App\Contracts\PaymentGateway;
use App\Models\User;
use App\Support\Payment\Drivers\PipraPayDriver;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Manager;

final class PaymentManager extends Manager
{
    public function getDefaultDriver(): string
    {
        return $this->config->get('payment.default');
    }

    /**
     * Get a payment gateway configured specifically for a user (or their reseller parent).
     */
    public function forUser(?User $user, string $gateway = 'piprapay'): PaymentGateway
    {
        if ($gateway === 'piprapay' && $user) {
            $sp = $user->parent;
            if ($sp && $sp->hasActivePiprapay()) {
                return new PipraPayDriver($sp->getPiprapayConfig());
            }
        }

        return $this->driver($gateway);
    }

    /**
     * Get a PipraPay driver instance with custom config array.
     */
    public function piprapayWithConfig(array $config): PipraPayDriver
    {
        return new PipraPayDriver($config);
    }

    /**
     * @throws ConnectionException
     */
    protected function createPiprapayDriver(): PaymentGateway
    {
        return new PipraPayDriver($this->config->get('payment.drivers.piprapay'));
    }
}
