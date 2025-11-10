@php $isEdit = isset($crew); @endphp

<form method="POST" action="{{ $isEdit ? route('crew.update', $crew) : route('crew.store') }}">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm">First name</label>
            <input name="first_name" value="{{ old('first_name', $crew->first_name ?? '') }}" class="w-full border rounded px-3 py-2" />
            @error('first_name')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
        </div>

        <div>
            <label class="block text-sm">Last name</label>
            <input name="last_name" value="{{ old('last_name', $crew->last_name ?? '') }}" class="w-full border rounded px-3 py-2" />
            @error('last_name')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
        </div>

        <div>
            <label class="block text-sm">Role</label>
            <input name="role" value="{{ old('role', $crew->role ?? '') }}" class="w-full border rounded px-3 py-2" />
        </div>

        <div>
            <label class="block text-sm">Ship</label>
            <select name="ship_id" class="w-full border rounded px-3 py-2">
                <option value="">-- None --</option>
                @foreach($ships as $id => $name)
                    <option value="{{ $id }}" {{ old('ship_id', $crew->ship_id ?? '') == $id ? 'selected' : '' }}>{{ $name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm">Phone</label>
            <input name="phone_number" value="{{ old('phone_number', $crew->phone_number ?? '') }}" class="w-full border rounded px-3 py-2" />
            @error('phone_number')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
        </div>

        <div>
            <label class="block text-sm">Nationality</label>
            <input name="nationality" value="{{ old('nationality', $crew->nationality ?? '') }}" class="w-full border rounded px-3 py-2" />
        </div>

        <div class="flex items-center">
            <label class="inline-flex items-center mt-2">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $crew->is_active ?? true) ? 'checked' : '' }} class="form-checkbox">
                <span class="ml-2">Active</span>
            </label>
        </div>
    </div>

    <div class="mt-4">
        <button class="px-4 py-2 bg-blue-600 text-white rounded">{{ $isEdit ? 'Update' : 'Create' }}</button>
        <a href="{{ route('crew.index') }}" class="ml-2 text-gray-600">Cancel</a>
    </div>
</form>
