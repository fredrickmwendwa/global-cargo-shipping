@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-xl font-semibold">Crew</h1>
    <a href="{{ route('crew.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">New Crew</a>
</div>

<div class="bg-white shadow rounded p-4">
    <table class="w-full table-auto">
        <thead>
            <tr class="text-left">
                <th class="px-2 py-2">Name</th>
                <th class="px-2 py-2">Role</th>
                <th class="px-2 py-2">Ship</th>
                <th class="px-2 py-2">Phone</th>
                <th class="px-2 py-2">Active</th>
                <th class="px-2 py-2">Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach($crew as $c)
            <tr class="border-t">
                <td class="px-2 py-2">{{ $c->first_name }} {{ $c->last_name }}</td>
                <td class="px-2 py-2">{{ $c->role }}</td>
                <td class="px-2 py-2">{{ $c->ship?->name }}</td>
                <td class="px-2 py-2">{{ $c->phone_number }}</td>
                <td class="px-2 py-2">{{ $c->is_active ? 'Yes' : 'No' }}</td>
                <td class="px-2 py-2">
                    <a href="{{ route('crew.show', $c) }}" class="text-blue-600 mr-2">View</a>
                    <a href="{{ route('crew.edit', $c) }}" class="text-yellow-600 mr-2">Edit</a>
                    <form action="{{ route('crew.destroy', $c) }}" method="POST" class="inline" onsubmit="return confirm('Deactivate crew member?');">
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
        {{ $crew->links() }}
    </div>
</div>
@endsection
