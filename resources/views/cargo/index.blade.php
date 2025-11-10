@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-xl font-semibold">Cargo</h1>
    <a href="{{ route('cargo.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">New Cargo</a>
</div>

<div class="bg-white shadow rounded p-4">
    <table class="w-full table-auto">
        <thead>
            <tr class="text-left">
                <th class="px-2 py-2">ID</th>
                <th class="px-2 py-2">Description</th>
                <th class="px-2 py-2">Weight</th>
                <th class="px-2 py-2">Type</th>
                <th class="px-2 py-2">Client</th>
                <th class="px-2 py-2">Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach($cargo as $c)
            <tr class="border-t">
                <td class="px-2 py-2">{{ $c->id }}</td>
                <td class="px-2 py-2">{{ \Illuminate\Support\Str::limit($c->description, 60) }}</td>
                <td class="px-2 py-2">{{ $c->weight }}</td>
                <td class="px-2 py-2">{{ $c->cargo_type }}</td>
                <td class="px-2 py-2">{{ $c->client?->full_name }}</td>
                <td class="px-2 py-2">
                    <a href="{{ route('cargo.show', $c) }}" class="text-blue-600 mr-2">View</a>
                    <a href="{{ route('cargo.edit', $c) }}" class="text-yellow-600 mr-2">Edit</a>
                    <form action="{{ route('cargo.destroy', $c) }}" method="POST" class="inline" onsubmit="return confirm('Deactivate cargo?');">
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
        {{ $cargo->links() }}
    </div>
</div>
@endsection
