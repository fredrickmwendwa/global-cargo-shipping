@php $isEdit = isset($port); @endphp

<form method="POST" action="{{ $isEdit ? route('ports.update', $port) : route('ports.store') }}">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm">Name</label>
            <input name="name" value="{{ old('name', $port->name ?? '') }}" class="w-full border rounded px-3 py-2" />
            @error('name')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
        </div>

        <div>
            <label class="block text-sm">Country</label>
            <input name="country" value="{{ old('country', $port->country ?? '') }}" class="w-full border rounded px-3 py-2" />
            @error('country')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
        </div>

        <div>
            <label class="block text-sm">Port Type</label>
            <input name="port_type" value="{{ old('port_type', $port->port_type ?? '') }}" class="w-full border rounded px-3 py-2" />
        </div>

        <div>
            <label class="block text-sm">Coordinates</label>
            <input name="coordinates" value="{{ old('coordinates', $port->coordinates ?? '') }}" class="w-full border rounded px-3 py-2" />
        </div>

        <div>
            <label class="block text-sm">Depth (m)</label>
            <input name="depth" value="{{ old('depth', $port->depth ?? '') }}" class="w-full border rounded px-3 py-2" />
        </div>

        <div>
            <label class="block text-sm">Docking Capacity</label>
            <input name="docking_capacity" value="{{ old('docking_capacity', $port->docking_capacity ?? '') }}" class="w-full border rounded px-3 py-2" />
        </div>

        <div>
            <label class="block text-sm">Max Vessel Size</label>
            <input name="max_vessel_size" value="{{ old('max_vessel_size', $port->max_vessel_size ?? '') }}" class="w-full border rounded px-3 py-2" />
        </div>

        <div>
            <label class="block text-sm">Security Level</label>
            <input name="security_level" value="{{ old('security_level', $port->security_level ?? '') }}" class="w-full border rounded px-3 py-2" />
        </div>

        <div class="col-span-2">
            <label class="block text-sm">Operational Hours</label>
            <input name="operational_hours" value="{{ old('operational_hours', $port->operational_hours ?? '') }}" class="w-full border rounded px-3 py-2" />
        </div>

        <div>
            <label class="block text-sm">Port Manager</label>
            <input name="port_manager" value="{{ old('port_manager', $port->port_manager ?? '') }}" class="w-full border rounded px-3 py-2" />
        </div>

        <div>
            <label class="block text-sm">Contact Info</label>
            <input name="port_contact_info" value="{{ old('port_contact_info', $port->port_contact_info ?? '') }}" class="w-full border rounded px-3 py-2" />
        </div>

        <div>
            <label class="inline-flex items-center mt-2">
                <input type="checkbox" name="customs_authorized" value="1" {{ old('customs_authorized', $port->customs_authorized ?? false) ? 'checked' : '' }} class="form-checkbox">
                <span class="ml-2">Customs Authorized</span>
            </label>
        </div>

        <div class="flex items-center">
            <label class="inline-flex items-center mt-2">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $port->is_active ?? true) ? 'checked' : '' }} class="form-checkbox">
                <span class="ml-2">Active</span>
            </label>
        </div>
    </div>

    <div class="mt-4">
        <button class="px-4 py-2 bg-blue-600 text-white rounded">{{ $isEdit ? 'Update' : 'Create' }}</button>
        <a href="{{ route('ports.index') }}" class="ml-2 text-gray-600">Cancel</a>
    </div>
</form>
