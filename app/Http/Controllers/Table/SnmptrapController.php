<?php

namespace App\Http\Controllers\Table;

use App\Models\Device;
use App\Models\Snmptrap;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use LibreNMS\Util\Time;

/**
 * @extends TableController<Snmptrap>
 */
class SnmptrapController extends TableController
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'device' => 'required|int',
            ...Snmptrap::filterValidationRules(),
        ];
    }

    /**
     * @return string[]
     */
    protected function sortFields(Request $request): array
    {
        return ['received_at', 'trap_oid', 'handled'];
    }

    public function baseQuery(Request $request): Builder
    {
        $device = Device::findOrFail($request->integer('device'));
        $this->authorize('view', $device);
        $this->authorize('viewAny', Snmptrap::class);

        return Snmptrap::hasAccess($request->user())
            ->where('device_id', $device->device_id)
            ->when($request->array('filter'), fn ($query, $filters) => $query->applyFilters($filters));
    }

    /**
     * @param  Snmptrap  $model
     * @return array<string, scalar>
     */
    public function formatItem(Model $model): array
    {
        return [
            'received_at' => Time::format($model->received_at, 'compact'),
            'trap_oid' => htmlspecialchars($model->trap_oid),
            'varbinds' => collect($model->varbinds)
                ->map(fn (array $varbind): string => htmlspecialchars($varbind['oid'] . ' = ' . $varbind['value']))
                ->implode('<br>'),
            'handled' => $model->handled
                ? '<span class="label label-success">' . __('Yes') . '</span>'
                : '<span class="label label-default">' . __('No') . '</span>',
        ];
    }
}
