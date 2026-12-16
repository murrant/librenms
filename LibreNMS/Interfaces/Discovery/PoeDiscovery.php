<?php

declare(strict_types=1);

namespace LibreNMS\Interfaces\Discovery;

use App\Models\PortPoe;
use Illuminate\Support\Collection;
use LibreNMS\Exceptions\SnmpConnectionException;

interface PoeDiscovery
{
    /**
     * Discover the ports that supply power over Ethernet, with their settings and current readings in watts.
     * Set port_id and poe_index, the index of the port in the device's PoE table that polling keys its readings by.
     * Leave enabled null when the device does not report it, it is implied from the status or the power draw.
     *
     * @return Collection<int, PortPoe>
     *
     * @throws SnmpConnectionException when the device did not answer, the discovered ports are kept
     */
    public function discoverPoe(): Collection;
}
