<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class MonitorBackupFeeding extends Command
{
    protected $signature = 'feeding:monitor-backup';

    protected $description =
        'Automatic backup command creation remains disabled while AI is in synthetic shadow mode';

    public function handle(): int
    {
        $this->warn(
            'Automatic backup feeding is disabled. The current candidate uses synthetic data and is not validated for real-world feeding decisions.'
        );

        return self::SUCCESS;
    }
}
