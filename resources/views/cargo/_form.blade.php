@php $isEdit = isset($cargo); @endphp

<form method="POST" action="{{ $isEdit ? route('cargo.update', $cargo) : route('cargo.store') }}">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="grid grid-cols-2 gap-4">
        <div class="col-span-2">
            <label class="block text-sm">Description</label>
            <textarea name="description" class="w-full border rounded px-3 py-2">{{ old('description', $cargo->description ?? '') }}</textarea>
        </div>

        <div>
            <label class="block text-sm">Weight</label>
            <input name="weight" value="{{ old('weight', $cargo->weight ?? '') }}" class="w-full border rounded px-3 py-2" />
            @error('weight')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
        </div>

        <div>
            <label class="block text-sm">Volume</label>
            <input name="volume" value="{{ old('volume', $cargo->volume ?? '') }}" class="w-full border rounded px-3 py-2" />
        </div>

        <div>
            <label class="block text-sm">Client</label>
            <select name="client_id" class="w-full border rounded px-3 py-2">
                <option value="">-- None --</option>
                @foreach($clients as $id => $fname)
                    <option value="{{ $id }}" {{ old('client_id', $cargo->client_id ?? '') == $id ? 'selected' : '' }}>{{ $fname }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm">Cargo Type</label>
            <select name="cargo_type" class="w-full border rounded px-3 py-2">
                @php $types = ['perishable','dangerous','general','other']; @endphp
                @foreach($types as $t)
                    <option value="{{ $t }}" {{ old('cargo_type', $cargo->cargo_type ?? '') == $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex items-center">
            <label class="inline-flex items-center mt-2">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $cargo->is_active ?? true) ? 'checked' : '' }} class="form-checkbox">
                <span class="ml-2">Active</span>
            </label>
        </div>
    </div>

    <div class="mt-4">
        <button class="px-4 py-2 bg-blue-600 text-white rounded">{{ $isEdit ? 'Update' : 'Create' }}</button>
        <a href="{{ route('cargo.index') }}" class="ml-2 text-gray-600">Cancel</a>
    </div>
</form>
