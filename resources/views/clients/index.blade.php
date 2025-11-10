@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-xl font-semibold">Clients</h1>
    <a href="{{ route('clients.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">New Client</a>
</div>

<div class="bg-white shadow rounded p-4">
    <table class="w-full table-auto">
        <thead>
            <tr class="text-left">
                <th class="px-2 py-2">Name</th>
                <th class="px-2 py-2">Email</th>
                <th class="px-2 py-2">Phone</th>
                <th class="px-2 py-2">Active</th>
                <th class="px-2 py-2">Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach($clients as $client)
            <tr class="border-t">
                <td class="px-2 py-2">{{ $client->full_name }}</td>
                <td class="px-2 py-2">{{ $client->email_address }}</td>
                <td class="px-2 py-2">{{ $client->phone_number }}</td>
                <td class="px-2 py-2">{{ $client->is_active ? 'Yes' : 'No' }}</td>
                <td class="px-2 py-2">
                    <a href="{{ route('clients.show', $client) }}" class="text-blue-600 mr-2">View</a>
                    <a href="{{ route('clients.edit', $client) }}" class="text-yellow-600 mr-2">Edit</a>
                    <form action="{{ route('clients.destroy', $client) }}" method="POST" class="inline" onsubmit="return confirm('Deactivate client?');">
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
        {{ $clients->links() }}
    </div>
</div>
@endsection
