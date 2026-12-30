@php($editing = $batch->exists)

<form method="POST" action="{{ $editing ? route('batches.update', $batch) : route('batches.store') }}">
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <div class="card">
        <div class="form-grid">
            <div class="field full">
                <label for="medicine_id">{{ __('app.field.medicine') }} *</label>
                <select id="medicine_id" name="medicine_id" required>
                    <option value="">{{ __('app.batch.select_medicine') }}</option>
                    @foreach ($medicines as $medicine)
                        <option value="{{ $medicine->id }}"
                            @selected((int) old('medicine_id', $batch->medicine_id) === $medicine->id)>
                            {{ $medicine->name }} ({{ $medicine->unit }})
                        </option>
                    @endforeach
                </select>
                @error('medicine_id') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label for="batch_number">{{ __('app.field.batch_number') }} *</label>
                <input type="text" id="batch_number" name="batch_number" value="{{ old('batch_number', $batch->batch_number) }}" required>
                @error('batch_number') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label for="quantity">{{ __('app.field.quantity') }} *</label>
                <input type="number" min="0" id="quantity" name="quantity" value="{{ old('quantity', $batch->quantity ?? 0) }}" required>
                @error('quantity') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label for="expiry_date">{{ __('app.field.expiry_date') }} *</label>
                <input type="date" id="expiry_date" name="expiry_date"
                       value="{{ old('expiry_date', $batch->expiry_date?->format('Y-m-d')) }}" required>
                @error('expiry_date') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label for="purchase_price">{{ __('app.field.purchase_price') }}</label>
                <input type="number" step="0.01" min="0" id="purchase_price" name="purchase_price"
                       value="{{ old('purchase_price', $batch->purchase_price) }}">
                @error('purchase_price') <div class="error">{{ $message }}</div> @enderror
            </div>
        </div>

        <button type="submit" class="btn">{{ $editing ? __('app.batch.update') : __('app.batch.save') }}</button>
        <a href="{{ route('batches.index') }}" class="btn secondary">{{ __('app.action.cancel') }}</a>
    </div>
</form>
