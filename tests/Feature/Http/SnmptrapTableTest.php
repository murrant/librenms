<?php

declare(strict_types=1);

namespace LibreNMS\Tests\Feature\Http;

use App\Models\Device;
use App\Models\Snmptrap;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use LibreNMS\Tests\TestCase;
use Spatie\Permission\Models\Role;

final class SnmptrapTableTest extends TestCase
{
    use DatabaseTransactions;

    public function testListsOnlyTheRequestedDeviceTheUserCanView(): void
    {
        $device = Device::factory()->create();
        $other = Device::factory()->create();
        Snmptrap::factory()->create(['device_id' => $device->device_id, 'trap_oid' => 'IF-MIB::linkDown']);
        Snmptrap::factory()->create(['device_id' => $other->device_id, 'trap_oid' => 'IF-MIB::linkUp']);

        $user = User::factory()->create(['enabled' => 1])->assignRole(Role::findOrCreate('user'));
        $user->devicesOwned()->attach($device);

        $this->assertSame(['IF-MIB::linkDown'], $this->rows($user, ['device' => $device->device_id])->pluck('trap_oid')->all());

        $this->actingAs($user)
            ->postJson(route('table.snmptraps'), ['current' => 1, 'rowCount' => 50, 'device' => $other->device_id])
            ->assertForbidden();
    }

    public function testSearchMatchesVarbindValues(): void
    {
        $device = Device::factory()->create();
        Snmptrap::factory()->create(['device_id' => $device->device_id, 'trap_oid' => 'IF-MIB::linkDown', 'varbinds' => [
            ['oid' => 'IF-MIB::ifDescr.3', 'value' => 'GigabitEthernet0/3'],
        ]]);
        Snmptrap::factory()->create(['device_id' => $device->device_id, 'trap_oid' => 'IF-MIB::linkUp', 'varbinds' => [
            ['oid' => 'IF-MIB::ifDescr.4', 'value' => 'GigabitEthernet0/4'],
        ]]);

        $admin = User::factory()->create(['enabled' => 1])->assignRole(Role::findOrCreate('admin'));
        $rows = $this->rows($admin, ['device' => $device->device_id, 'filter' => ['search' => ['contains' => 'Ethernet0/3']]]);

        $this->assertSame(['IF-MIB::linkDown'], $rows->pluck('trap_oid')->all());
        $this->assertSame('IF-MIB::ifDescr.3 = GigabitEthernet0/3', $rows[0]['varbinds']);
    }

    /**
     * @param  array<string, mixed>  $parameters
     * @return \Illuminate\Support\Collection<int, array<string, string>>
     */
    private function rows(User $user, array $parameters): \Illuminate\Support\Collection
    {
        return $this->actingAs($user)
            ->postJson(route('table.snmptraps'), ['current' => 1, 'rowCount' => 50, ...$parameters])
            ->assertOk()
            ->collect('rows');
    }
}
