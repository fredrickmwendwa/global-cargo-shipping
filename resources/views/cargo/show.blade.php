@extends('layouts.app')

@section('content')
<div class="bg-white shadow rounded p-6">
    <h1 class="text-xl font-semibold mb-2">Cargo #{{ $cargo->id }}</h1>

    <div class="grid grid-cols-2 gap-4">
        <div><strong>Description:</strong> <div class="mt-1">{{ $cargo->description }}</div></div>
        <div><strong>Client:</strong> {{ $cargo->client?->full_name }}</div>
        <div><strong>Weight:</strong> {{ $cargo->weight }}</div>
        <div><strong>Volume:</strong> {{ $cargo->volume }}</div>
        <div><strong>Type:</strong> {{ ucfirst($cargo->cargo_type) }}</div>
        <div><strong>Active:</strong> {{ $cargo->is_active ? 'Yes' : 'No' }}</div>
    </div>

    <div class="mt-4">
        <a href="{{ route('cargo.edit', $cargo) }}" class="px-4 py-2 bg-yellow-500 text-white rounded">Edit</a>
        <a href="{{ route('cargo.index') }}" class="ml-2 text-gray-600">Back</a>
    </div>
</div>
@endsection
