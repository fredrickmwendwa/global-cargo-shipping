@extends('layouts.app')

@section('content')
<div class="bg-white shadow rounded p-6">
    <h1 class="text-xl font-semibold mb-2">{{ $port->name }} — {{ $port->country }}</h1>

    <div class="grid grid-cols-2 gap-4">
        <div><strong>Type:</strong> {{ $port->port_type }}</div>
        <div><strong>Coordinates:</strong> {{ $port->coordinates }}</div>
        <div><strong>Depth (m):</strong> {{ $port->depth }}</div>
        <div><strong>Docking Cap.:</strong> {{ $port->docking_capacity }}</div>
        <div><strong>Security Level:</strong> {{ $port->security_level }}</div>
        <div><strong>Customs Authorized:</strong> {{ $port->customs_authorized ? 'Yes' : 'No' }}</div>
        <div><strong>Operational Hours:</strong> {{ $port->operational_hours }}</div>
        <div><strong>Port Manager:</strong> {{ $port->port_manager }}</div>
        <div class="col-span-2"><strong>Contact:</strong> {{ $port->port_contact_info }}</div>
    </div>

    <div class="mt-4">
        <a href="{{ route('ports.edit', $port) }}" class="px-4 py-2 bg-yellow-500 text-white rounded">Edit</a>
        <a href="{{ route('ports.index') }}" class="ml-2 text-gray-600">Back</a>
    </div>
</div>
@endsection
