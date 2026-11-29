<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Schedule;

Schedule::command('telescope:prune --hours=24')->daily();
Schedule::command('gateways:sync')->everyMinute()->withoutOverlapping(2);
Schedule::command('callers:sync-status')->everyMinute()->withoutOverlapping(2);
Schedule::command('calls:dispatch')->everyMinute()->withoutOverlapping(2);
Schedule::command('campaign:launch')->everyMinute()->withoutOverlapping(2);
Schedule::command('campaign:finish')->everyMinute()->withoutOverlapping(2);
Schedule::command('calls:reconcile')->everyMinute()->withoutOverlapping(2);
Schedule::command('signup-bonus:expire')->daily();
