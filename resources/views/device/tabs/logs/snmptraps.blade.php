@extends('layouts.librenmsv1')

@section('content')
    <x-device.page :device="$device" subtitle="{{ __('snmptraps.title') }}">
        <x-device.log-tabs :device="$device" tab="snmptraps" />
        <x-logs.snmptraps :device="$device" filter-name="device.snmptraps" :filter="$filter" :filter-fields="$filterFields" />
    </x-device.page>
@endsection
