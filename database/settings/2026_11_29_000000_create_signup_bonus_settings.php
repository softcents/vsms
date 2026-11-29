<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('signup_bonus.enabled', false);
        $this->migrator->add('signup_bonus.amount', 0.0);
        $this->migrator->add('signup_bonus.starts_at', null);
        $this->migrator->add('signup_bonus.ends_at', null);
        $this->migrator->add('signup_bonus.validity_days', 0);
    }
};
