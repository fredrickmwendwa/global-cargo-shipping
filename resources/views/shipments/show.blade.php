@extends('layouts.app')

@section('content')
<div class="bg-white shadow rounded p-6">
    <h1 class="text-xl font-semibold mb-2">Shipment #{{ $shipment->id }}</h1>

    <div class="grid grid-cols-2 gap-4">
        <div><strong>Cargo:</strong> {{ $shipment->cargo?->description }}</div>
        <div><strong>Ship:</strong> {{ $shipment->ship?->name }}</div>
        <div><strong>Origin:</strong> {{ $shipment->originPort?->name }}</div>
        <div><strong>Destination:</strong> {{ $shipment->destinationPort?->name }}</div>
        <div><strong>Departure:</strong> {{ $shipment->departure_date }}</div>
        <div><strong>Estimated Arrival:</strong> {{ $shipment->arrival_estimate }}</div>
        <div><strong>Actual Arrival:</strong> {{ $shipment->actual_arrival_date ?? 'N/A' }}</div>
        <div><strong>Status:</strong> {{ ucfirst($shipment->status) }}</div>
        <div><strong>Active:</strong> {{ $shipment->is_active ? 'Yes' : 'No' }}</div>
    </div>

    <div class="mt-4">
        <a href="{{ route('shipments.edit', $shipment) }}" class="px-4 py-2 bg-yellow-500 text-white rounded">Edit</a>
        <a href="{{ route('shipments.index') }}" class="ml-2 text-gray-600">Back</a>
    </div>
</div>
@endsection
