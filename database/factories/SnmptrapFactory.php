<?php

namespace Database\Factories;

use App\Models\Device;
use App\Models\Snmptrap;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Snmptrap>
 */
class SnmptrapFactory extends Factory
{
    public function definition(): array
    {
        $ip = $this->faker->ipv4();

        return [
            'device_id' => Device::factory(),
            'hostname' => $ip,
            'ip' => $ip,
            'trap_oid' => $this->faker->randomElement(['IF-MIB::linkDown', 'IF-MIB::linkUp', 'SNMPv2-MIB::coldStart']),
            'varbinds' => [
                ['oid' => 'DISMAN-EVENT-MIB::sysUpTimeInstance', 'value' => '0:1:02:03.45'],
                ['oid' => 'IF-MIB::ifIndex.' . $this->faker->numberBetween(1, 48), 'value' => (string) $this->faker->numberBetween(1, 48)],
            ],
            'handled' => true,
            'received_at' => $this->faker->dateTimeThisMonth(),
        ];
    }
}
