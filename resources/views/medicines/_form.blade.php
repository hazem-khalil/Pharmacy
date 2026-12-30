@php($editing = $medicine->exists)

<form method="POST" action="{{ $editing ? route('medicines.update', $medicine) : route('medicines.store') }}">
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <div class="card">
        <div class="form-grid">
            <div class="field">
                <label for="name">{{ __('app.field.name') }} *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $medicine->name) }}" required>
                @error('name') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label for="generic_name">{{ __('app.field.generic_name') }}</label>
                <input type="text" id="generic_name" name="generic_name" value="{{ old('generic_name', $medicine->generic_name) }}">
                @error('generic_name') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label for="brand">{{ __('app.field.brand') }}</label>
                <input type="text" id="brand" name="brand" value="{{ old('brand', $medicine->brand) }}">
                @error('brand') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label for="category">{{ __('app.field.category') }} *</label>
                <input type="text" id="category" name="category" value="{{ old('category', $medicine->category) }}"
                       list="category-options" required>
                <datalist id="category-options">
                    @foreach (__('app.categories') as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </datalist>
                @error('category') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label for="barcode">{{ __('app.field.barcode') }}</label>
                <input type="text" id="barcode" name="barcode" value="{{ old('barcode', $medicine->barcode) }}">
                <div class="muted" style="font-size: 12px">{{ __('app.field.barcode_hint') }}</div>
                @error('barcode') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label for="unit">{{ __('app.field.unit') }} *</label>
                <input type="text" id="unit" name="unit" value="{{ old('unit', $medicine->unit ?? 'box') }}"
                       list="unit-options" required>
                <datalist id="unit-options">
                    @foreach (__('app.units') as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </datalist>
                @error('unit') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label for="price">{{ __('app.field.price') }} *</label>
                <input type="number" step="0.01" min="0" id="price" name="price"
                       value="{{ old('price', $medicine->price ?? '0.00') }}" required>
                @error('price') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label for="reorder_level">{{ __('app.field.reorder_level') }} *</label>
                <input type="number" min="0" id="reorder_level" name="reorder_level"
                       value="{{ old('reorder_level', $medicine->reorder_level ?? 10) }}" required>
                <div class="muted" style="font-size: 12px">{{ __('app.field.reorder_hint') }}</div>
                @error('reorder_level') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="field full">
                <label for="description">{{ __('app.field.description') }}</label>
                <textarea id="description" name="description" rows="3">{{ old('description', $medicine->description) }}</textarea>
                @error('description') <div class="error">{{ $message }}</div> @enderror
            </div>
        </div>

        <button type="submit" class="btn">{{ $editing ? __('app.medicine.update') : __('app.medicine.save') }}</button>
        <a href="{{ route('medicines.index') }}" class="btn secondary">{{ __('app.action.cancel') }}</a>
    </div>
</form>
