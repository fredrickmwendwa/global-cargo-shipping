@extends('layouts.app')
@section('content')
<div class="bg-white shadow rounded p-6">
    <h1 class="text-xl font-semibold mb-2">{{ $client->full_name }}</h1>

    <div class="grid grid-cols-2 gap-4">
        <div><strong>Email:</strong> {{ $client->email_address }}</div>
        <div><strong>Phone:</strong> {{ $client->phone_number }}</div>
        <div class="col-span-2"><strong>Address:</strong> <div class="mt-1 text-gray-700">{{ $client->address }}</div></div>
        <div><strong>Active:</strong> {{ $client->is_active ? 'Yes' : 'No' }}</div>
        <div><strong>Created:</strong> {{ $client->created_at->toDayDateTimeString() }}</div>
    </div>

    <div class="mt-4">
        <a href="{{ route('clients.edit', $client) }}" class="px-4 py-2 bg-yellow-500 text-white rounded">Edit</a>
        <a href="{{ route('clients.index') }}" class="ml-2 text-gray-600">Back</a>
    </div>
</div>
@endsection
