@php $isEdit = isset($ship); @endphp

<form method="POST" action="{{ $isEdit ? route('ships.update', $ship) : route('ships.store') }}">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm">Name</label>
            <input name="name" value="{{ old('name', $ship->name ?? '') }}" class="w-full border rounded px-3 py-2" />
            @error('name')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
        </div>

        <div>
            <label class="block text-sm">Registration Number</label>
            <input name="registration_number" value="{{ old('registration_number', $ship->registration_number ?? '') }}" class="w-full border rounded px-3 py-2" />
            @error('registration_number')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
        </div>

        <div>
            <label class="block text-sm">Capacity (tonnes)</label>
            <input name="capacity_in_tonnes" value="{{ old('capacity_in_tonnes', $ship->capacity_in_tonnes ?? '') }}" class="w-full border rounded px-3 py-2" />
            @error('capacity_in_tonnes')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
        </div>

        <div>
            <label class="block text-sm">Type</label>
            <select name="type" class="w-full border rounded px-3 py-2">
                @php
                    $types = ['cargo ship','passenger ship','military ship','icebreaker','fishing vessel','barge ship'];
                @endphp
                @foreach($types as $t)
                    <option value="{{ $t }}" {{ old('type', $ship->type ?? '') == $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>
                @endforeach
            </select>
            @error('type')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
        </div>

        <div>
            <label class="block text-sm">Status</label>
            <select name="status" class="w-full border rounded px-3 py-2">
                @php $statuses = ['active','under maintenance','decommissioned']; @endphp
                @foreach($statuses as $s)
                    <option value="{{ $s }}" {{ old('status', $ship->status ?? '') == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
            @error('status')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
        </div>

        <div class="flex items-center">
            <label class="inline-flex items-center mt-2">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $ship->is_active ?? true) ? 'checked' : '' }} class="form-checkbox">
                <span class="ml-2">Active</span>
            </label>
        </div>
    </div>

    <div class="mt-4">
        <button class="px-4 py-2 bg-blue-600 text-white rounded">{{ $isEdit ? 'Update' : 'Create' }}</button>
        <a href="{{ route('ships.index') }}" class="ml-2 text-gray-600">Cancel</a>
    </div>
</form>
