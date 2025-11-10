@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-xl font-semibold">Ships</h1>
    <a href="{{ route('ships.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">New Ship</a>
</div>

<div class="bg-white shadow rounded p-4">
    <table class="w-full table-auto">
        <thead>
            <tr class="text-left">
                <th class="px-2 py-2">Name</th>
                <th class="px-2 py-2">Registration</th>
                <th class="px-2 py-2">Capacity (t)</th>
                <th class="px-2 py-2">Type</th>
                <th class="px-2 py-2">Status</th>
                <th class="px-2 py-2">Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach($ships as $ship)
            <tr class="border-t">
                <td class="px-2 py-2">{{ $ship->name }}</td>
                <td class="px-2 py-2">{{ $ship->registration_number }}</td>
                <td class="px-2 py-2">{{ $ship->capacity_in_tonnes }}</td>
                <td class="px-2 py-2">{{ $ship->type }}</td>
                <td class="px-2 py-2">{{ ucfirst($ship->status) }}</td>
                <td class="px-2 py-2">
                    <a href="{{ route('ships.show', $ship) }}" class="text-blue-600 mr-2">View</a>
                    <a href="{{ route('ships.edit', $ship) }}" class="text-yellow-600 mr-2">Edit</a>
                    <form action="{{ route('ships.destroy', $ship) }}" method="POST" class="inline" onsubmit="return confirm('Decommission ship?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600">Deactivate</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $ships->links() }}
    </div>
</div>
@endsection
