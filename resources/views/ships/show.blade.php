@extends('layouts.app')

@section('content')
<div class="bg-white shadow rounded p-6">
    <h1 class="text-xl font-semibold mb-2">{{ $ship->name }}</h1>
    <div class="grid grid-cols-2 gap-4">
        <div><strong>Registration:</strong> {{ $ship->registration_number }}</div>
        <div><strong>Type:</strong> {{ $ship->type }}</div>
        <div><strong>Capacity (t):</strong> {{ $ship->capacity_in_tonnes }}</div>
        <div><strong>Status:</strong> {{ ucfirst($ship->status) }}</div>
        <div><strong>Active:</strong> {{ $ship->is_active ? 'Yes' : 'No' }}</div>
        <div><strong>Created:</strong> {{ $ship->created_at->toDayDateTimeString() }}</div>
    </div>

    <div class="mt-4">
        <a href="{{ route('ships.edit', $ship) }}" class="px-4 py-2 bg-yellow-500 text-white rounded">Edit</a>
        <a href="{{ route('ships.index') }}" class="ml-2 text-gray-600">Back</a>
    </div>
</div>
@endsection
