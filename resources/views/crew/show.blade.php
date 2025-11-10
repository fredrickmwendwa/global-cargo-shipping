@extends('layouts.app')

@section('content')
<div class="bg-white shadow rounded p-6">
    <h1 class="text-xl font-semibold mb-2">{{ $crew->first_name }} {{ $crew->last_name }}</h1>

    <div class="grid grid-cols-2 gap-4">
        <div><strong>Role:</strong> {{ $crew->role }}</div>
        <div><strong>Ship:</strong> {{ $crew->ship?->name }}</div>
        <div><strong>Phone:</strong> {{ $crew->phone_number }}</div>
        <div><strong>Nationality:</strong> {{ $crew->nationality }}</div>
        <div><strong>Active:</strong> {{ $crew->is_active ? 'Yes' : 'No' }}</div>
        <div><strong>Created:</strong> {{ $crew->created_at->toDayDateTimeString() }}</div>
    </div>

    <div class="mt-4">
        <a href="{{ route('crew.edit', $crew) }}" class="px-4 py-2 bg-yellow-500 text-white rounded">Edit</a>
        <a href="{{ route('crew.index') }}" class="ml-2 text-gray-600">Back</a>
    </div>
</div>
@endsection
