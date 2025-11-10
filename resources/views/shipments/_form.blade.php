@php $isEdit = isset($shipment); @endphp

<form method="POST" action="{{ $isEdit ? route('shipments.update', $shipment) : route('shipments.store') }}">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm">Cargo</label>
            <select name="cargo_id" class="w-full border rounded px-3 py-2">
                <option value="">-- Select Cargo --</option>
                @foreach($cargo as $id => $desc)
                    <option value="{{ $id }}" {{ old('cargo_id', $shipment->cargo_id ?? '') == $id ? 'selected' : '' }}>{{ \Illuminate\Support\Str::limit($desc,60) }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm">Ship</label>
            <select name="ship_id" class="w-full border rounded px-3 py-2">
                <option value="">-- Select Ship --</option>
                @foreach($ships as $id => $name)
                    <option value="{{ $id }}" {{ old('ship_id', $shipment->ship_id ?? '') == $id ? 'selected' : '' }}>{{ $name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm">Origin Port</label>
            <select name="origin_port_id" class="w-full border rounded px-3 py-2">
                <option value="">-- Select Origin --</option>
                @foreach($ports as $id => $name)
                    <option value="{{ $id }}" {{ old('origin_port_id', $shipment->origin_port_id ?? '') == $id ? 'selected' : '' }}>{{ $name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm">Destination Port</label>
            <select name="destination_port_id" class="w-full border rounded px-3 py-2">
                <option value="">-- Select Destination --</option>
                @foreach($ports as $id => $name)
                    <option value="{{ $id }}" {{ old('destination_port_id', $shipment->destination_port_id ?? '') == $id ? 'selected' : '' }}>{{ $name }}</option>
                @endforeach
            </select>
            @error('destination_port_id')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
        </div>

        <div>
            <label class="block text-sm">Departure Date</label>
            <input type="date" name="departure_date" value="{{ old('departure_date', $shipment->departure_date ?? '') }}" class="w-full border rounded px-3 py-2" />
        </div>

        <div>
            <label class="block text-sm">Arrival Estimate</label>
            <input type="date" name="arrival_estimate" value="{{ old('arrival_estimate', $shipment->arrival_estimate ?? '') }}" class="w-full border rounded px-3 py-2" />
        </div>

        <div>
            <label class="block text-sm">Actual Arrival</label>
            <input type="date" name="actual_arrival_date" value="{{ old('actual_arrival_date', $shipment->actual_arrival_date ?? '') }}" class="w-full border rounded px-3 py-2" />
        </div>

        <div>
            <label class="block text-sm">Status</label>
            <select name="status" class="w-full border rounded px-3 py-2">
                @php $statuses = ['pending','in_transit','delivered','delayed','cancelled']; @endphp
                @foreach($statuses as $s)
                    <option value="{{ $s }}" {{ old('status', $shipment->status ?? 'pending') == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex items-center">
            <label class="inline-flex items-center mt-2">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $shipment->is_active ?? true) ? 'checked' : '' }} class="form-checkbox">
                <span class="ml-2">Active</span>
            </label>
        </div>
    </div>

    <div class="mt-4">
        <button class="px-4 py-2 bg-blue-600 text-white rounded">{{ $isEdit ? 'Update' : 'Create' }}</button>
        <a href="{{ route('shipments.index') }}" class="ml-2 text-gray-600">Cancel</a>
    </div>
</form>
