@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-xl font-semibold">Ports</h1>
    <a href="{{ route('ports.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">New Port</a>
</div>

<div class="bg-white shadow rounded p-4">
    <table class="w-full table-auto">
        <thead>
            <tr class="text-left">
                <th class="px-2 py-2">Name</th>
                <th class="px-2 py-2">Country</th>
                <th class="px-2 py-2">Type</th>
                <th class="px-2 py-2">Docking Cap.</th>
                <th class="px-2 py-2">Active</th>
                <th class="px-2 py-2">Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach($ports as $port)
            <tr class="border-t">
                <td class="px-2 py-2">{{ $port->name }}</td>
                <td class="px-2 py-2">{{ $port->country }}</td>
                <td class="px-2 py-2">{{ $port->port_type }}</td>
                <td class="px-2 py-2">{{ $port->docking_capacity }}</td>
                <td class="px-2 py-2">{{ $port->is_active ? 'Yes' : 'No' }}</td>
                <td class="px-2 py-2">
                    <a href="{{ route('ports.show', $port) }}" class="text-blue-600 mr-2">View</a>
                    <a href="{{ route('ports.edit', $port) }}" class="text-yellow-600 mr-2">Edit</a>
                    <form action="{{ route('ports.destroy', $port) }}" method="POST" class="inline" onsubmit="return confirm('Deactivate port?');">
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
        {{ $ports->links() }}
    </div>
</div>
@endsection
