<?php

namespace App\Models;

use App\Models\Traits\Filterable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @property int $id
 * @property int|null $device_id
 * @property string $hostname
 * @property string $ip
 * @property string $trap_oid
 * @property list<array{oid: string, value: string}> $varbinds
 * @property bool $handled
 * @property \Illuminate\Support\Carbon $received_at
 */
class Snmptrap extends DeviceRelatedModel
{
    use Filterable;

    /** @use HasFactory<\Database\Factories\SnmptrapFactory> */
    use HasFactory;

    public $timestamps = false;
    protected $fillable = ['device_id', 'hostname', 'ip', 'trap_oid', 'varbinds', 'handled', 'received_at'];

    /** @var string[] */
    protected array $filterable = ['trap_oid', 'handled', 'search'];

    protected function casts(): array
    {
        return [
            'varbinds' => 'array',
            'handled' => 'boolean',
            'received_at' => 'datetime',
        ];
    }

    /**
     * Keep slashes and unicode readable in the stored varbinds so the search can match them.
     *
     * @param  mixed  $value
     * @param  int  $flags
     * @return string|false
     */
    protected function asJson($value, $flags = 0)
    {
        return parent::asJson($value, $flags | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    /**
     * @return array<array{key: string, label: string, type: string, search?: bool}>
     */
    public static function filterFieldDefinitions(): array
    {
        return [
            ['key' => 'search', 'label' => __('snmptraps.search'), 'type' => 'text', 'search' => true],
            ['key' => 'trap_oid', 'label' => __('snmptraps.trap_oid'), 'type' => 'text'],
            ['key' => 'handled', 'label' => __('snmptraps.handled'), 'type' => 'boolean'],
        ];
    }

    /**
     * @param  Builder<static>  $query
     * @param  array{operator?: string, wildcard?: string, not?: bool, null?: bool, set?: bool}  $config
     */
    public function filterSearch(Builder $query, mixed $value, array $config): void
    {
        $this->applyFilterSearch(['trap_oid', 'varbinds'], $query, $value, $config);
    }
}
