@php
    $isEdit = isset($client);
@endphp

<form method="POST" action="{{ $isEdit ? route('clients.update', $client) : route('clients.store') }}">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm">First name</label>
            <input name="first_name" value="{{ old('first_name', $client->first_name ?? '') }}" class="w-full border rounded px-3 py-2" />
            @error('first_name')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="block text-sm">Last name</label>
            <input name="last_name" value="{{ old('last_name', $client->last_name ?? '') }}" class="w-full border rounded px-3 py-2" />
            @error('last_name')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
        </div>

        <div>
            <label class="block text-sm">Email</label>
            <input name="email_address" value="{{ old('email_address', $client->email_address ?? '') }}" class="w-full border rounded px-3 py-2" />
            @error('email_address')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
        </div>

        <div>
            <label class="block text-sm">Phone</label>
            <input name="phone_number" value="{{ old('phone_number', $client->phone_number ?? '') }}" class="w-full border rounded px-3 py-2" />
            @error('phone_number')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
        </div>

        <div class="col-span-2">
            <label class="block text-sm">Address</label>
            <textarea name="address" class="w-full border rounded px-3 py-2">{{ old('address', $client->address ?? '') }}</textarea>
        </div>

        <div>
            <label class="inline-flex items-center mt-2">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $client->is_active ?? true) ? 'checked' : '' }} class="form-checkbox">
                <span class="ml-2">Active</span>
            </label>
        </div>
    </div>

    <div class="mt-4">
        <button class="px-4 py-2 bg-blue-600 text-white rounded">{{ $isEdit ? 'Update' : 'Create' }}</button>
        <a href="{{ route('clients.index') }}" class="ml-2 text-gray-600">Cancel</a>
    </div>
</form>
