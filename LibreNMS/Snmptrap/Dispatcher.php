<?php

/**
 * Dispatcher.php
 *
 * Creates the correct handler for the trap and then sends it the trap.
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program.  If not, see <https://www.gnu.org/licenses/>.
 *
 * @link       https://www.librenms.org
 *
 * @copyright  2018 Tony Murray
 * @author     Tony Murray <murraytony@gmail.com>
 */

namespace LibreNMS\Snmptrap;

use App\Facades\LibrenmsConfig;
use App\Models\Device;
use App\Models\Eventlog;
use App\Models\Snmptrap;
use LibreNMS\Alert\AlertRules;
use LibreNMS\Snmptrap\Handlers\Fallback;
use Log;

class Dispatcher
{
    /**
     * Instantiate the correct handler for this trap and call it's handle method
     */
    public static function handle(Trap $trap): bool
    {
        $device = $trap->getDevice();
        if (! $device instanceof Device) {
            Log::warning('Could not find device for trap', ['trap_text' => $trap->raw]);
            self::store($trap, null, false);

            return false;
        }

        if ($trap->findOid('iso.3.6.1.6.3.1.1.4.1.0')) {
            // Even the TrapOid is not properly converted to text, so snmptrapd is probably not
            // configured with any MIBs (-M and/or -m).
            // LibreNMS snmptraps code cannot process received data. Let's inform the user.
            Eventlog::log('Misconfigured MIBS or MIBDIRS for snmptrapd, check https://docs.librenms.org/Extensions/SNMP-Trap-Handler/ : ' . $trap->raw, $device, 'system');
            self::store($trap, $device, false);

            return false;
        }

        // note, this doesn't clear the resolved SnpmtrapHandler so only one per run
        /** @var \LibreNMS\Interfaces\SnmptrapHandler $handler */
        $handler = app(\LibreNMS\Interfaces\SnmptrapHandler::class, [$trap->getTrapOid()]);
        $handler->handle($device, $trap);

        $fallback = $handler instanceof Fallback;
        self::store($trap, $device, ! $fallback);

        // log an event if appropriate
        $logging = LibrenmsConfig::get('snmptraps.eventlog', 'unhandled');
        if ($logging == 'all' || ($fallback && $logging == 'unhandled')) {
            $trap->log($trap->getTrapOid());
        }

        new AlertRules($device)->run();

        return ! $fallback;
    }

    private static function store(Trap $trap, ?Device $device, bool $handled): void
    {
        Snmptrap::create([
            'device_id' => $device?->device_id,
            'hostname' => $trap->hostname,
            'ip' => (string) $trap->ip,
            'trap_oid' => $trap->getTrapOid(),
            'varbinds' => $trap->getVarbinds(),
            'handled' => $handled,
            'received_at' => now(),
        ]);
    }
}
