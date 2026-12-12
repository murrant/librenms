@props([
    'device',
    'filterName',
    'filter' => [],
    'filterFields' => [],
])

<x-panel title="{{ __('snmptraps.title') }}">
    <x-slot:table>
        <div class="table-responsive">
            <table id="snmptraps" class="table table-hover table-condensed table-striped" data-url="{{ route('table.snmptraps') }}">
                <thead>
                <tr>
                    <th data-column-id="received_at" data-order="desc">{{ __('snmptraps.received') }}</th>
                    <th data-column-id="trap_oid">{{ __('snmptraps.trap_oid') }}</th>
                    <th data-column-id="varbinds" data-sortable="false">{{ __('snmptraps.varbinds') }}</th>
                    <th data-column-id="handled">{{ __('snmptraps.handled') }}</th>
                </tr>
                </thead>
            </table>
        </div>
    </x-slot:table>
</x-panel>

<template id="snmptraps-filter">
    <x-filter :name="$filterName" :fields="$filterFields" :initial="$filter" />
</template>

@push('scripts')
<script>
    (function () {
        let filter = @js($filter);

        const grid = $("#snmptraps").bootgrid({
            ajax: true,
            rowCount: [50, 100, 250, -1],
            templates: {
                header: "<div id=\"@{{ctx.id}}\" class=\"@{{css.header}}\"><div class=\"snmptraps-actionbar tw:flex tw:flex-wrap tw:items-center tw:justify-between tw:gap-2\"><p class=\"@{{css.actions}}\"></p></div></div>",
                search: "" // replaced by the filter bar
            },
            post: function () {
                return {
                    device: @js($device->device_id),
                    filter: filter,
                };
            }
        });

        $('.snmptraps-actionbar').prepend(document.getElementById('snmptraps-filter').content.cloneNode(true));

        $(window).on('filter:apply', function (event) {
            const { name, filters, initial } = event.originalEvent.detail;
            if (!initial && name === @js($filterName)) {
                filter = filters;
                grid.bootgrid('reload');
            }
        });
    })();
</script>
@endpush
