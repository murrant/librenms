<?php

namespace App\Console\Commands;

use App\Console\LnmsCommand;
use App\Facades\LibrenmsConfig;
use App\Models\Snmptrap;
use Symfony\Component\Console\Input\InputArgument;

class MaintenanceCleanupSnmptraps extends LnmsCommand
{
    protected $name = 'maintenance:cleanup-snmptraps';

    public function __construct()
    {
        parent::__construct();
        $this->addArgument('days', InputArgument::OPTIONAL);
    }

    public function handle(): int
    {
        $days = $this->argument('days');

        if ($days === null) {
            $days = LibrenmsConfig::get('snmptraps_purge');

            if (! is_numeric($days)) {
                $this->warn(__('commands.maintenance:cleanup-snmptraps.bad_days_setting'));

                return 0;
            }
        } elseif (! is_numeric($days)) {
            $this->error(__('commands.maintenance:cleanup-snmptraps.bad_days_input'));

            return 1;
        }

        if ($days <= 0) {
            $this->warn(__('commands.maintenance:cleanup-snmptraps.disabled'));

            return 0;
        }

        $before = now()->subDays((int) $days);
        $deleted_total = 0;
        do {
            $deleted_rows = Snmptrap::where('received_at', '<=', $before)->limit(5000)->delete();
            $deleted_total += $deleted_rows;
        } while ($deleted_rows > 0);

        $this->line(__('commands.maintenance:cleanup-snmptraps.delete', ['days' => $days, 'count' => $deleted_total]));

        return 0;
    }
}
