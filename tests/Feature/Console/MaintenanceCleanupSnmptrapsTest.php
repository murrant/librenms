<?php

declare(strict_types=1);

namespace LibreNMS\Tests\Feature\Console;

use App\Facades\LibrenmsConfig;
use App\Models\Snmptrap;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use LibreNMS\Tests\DBTestCase;

final class MaintenanceCleanupSnmptrapsTest extends DBTestCase
{
    use DatabaseTransactions;

    public function testDeletesTrapsOlderThanThePurgeSetting(): void
    {
        LibrenmsConfig::set('snmptraps_purge', 7);
        $old = Snmptrap::factory()->create(['received_at' => now()->subDays(8)]);
        $recent = Snmptrap::factory()->create(['received_at' => now()->subDays(6)]);

        $this->artisan('maintenance:cleanup-snmptraps')->assertExitCode(0);

        $this->assertModelMissing($old);
        $this->assertModelExists($recent);
    }

    public function testZeroDaysKeepsEverything(): void
    {
        $old = Snmptrap::factory()->create(['received_at' => now()->subYears(2)]);

        $this->artisan('maintenance:cleanup-snmptraps', ['days' => 0])->assertExitCode(0);

        $this->assertModelExists($old);
    }
}
