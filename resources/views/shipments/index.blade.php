@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-xl font-semibold">Shipments</h1>
    <a href="{{ route('shipments.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">New Shipment</a>
</div>

<div class="bg-white shadow rounded p-4">
    <table class="w-full table-auto text-sm">
        <thead>
            <tr class="text-left">
                <th class="px-2 py-2">ID</th>
                <th class="px-2 py-2">Cargo</th>
                <th class="px-2 py-2">Ship</th>
                <th class="px-2 py-2">Origin</th>
                <th class="px-2 py-2">Destination</th>
                <th class="px-2 py-2">Departure</th>
                <th class="px-2 py-2">Status</th>
                <th class="px-2 py-2">Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach($shipments as $s)
            <tr class="border-t">
                <td class="px-2 py-2">{{ $s->id }}</td>
                <td class="px-2 py-2">{{ \Illuminate\Support\Str::limit($s->cargo?->description, 35) }}</td>
                <td class="px-2 py-2">{{ $s->ship?->name }}</td>
                <td class="px-2 py-2">{{ $s->originPort?->name }}</td>
                <td class="px-2 py-2">{{ $s->destinationPort?->name }}</td>
                <td class="px-2 py-2">{{ $s->departure_date }}</td>
                <td class="px-2 py-2">{{ ucfirst($s->status) }}</td>
                <td class="px-2 py-2">
                    <a href="{{ route('shipments.show', $s) }}" class="text-blue-600 mr-2">View</a>
                    <a href="{{ route('shipments.edit', $s) }}" class="text-yellow-600 mr-2">Edit</a>
                    <form action="{{ route('shipments.destroy', $s) }}" method="POST" class="inline" onsubmit="return confirm('Cancel shipment?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600">Cancel</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $shipments->links() }}
    </div>
</div>
@endsection
