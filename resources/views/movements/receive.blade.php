@extends('layouts.app')

@section('title', __('app.movement.receive_title'))

@section('content')
    <div class="page-head">
        <h1>{{ __('app.movement.receive_title') }} <span class="muted" style="font-size: 14px">{{ __('app.movement.receive_subtitle') }}</span></h1>
        <a href="{{ route('movements.index') }}" class="btn secondary">{{ __('app.action.back') }}</a>
    </div>

    <form method="POST" action="{{ route('movements.receive.store') }}">
        @csrf

        <div class="card">
            <div class="form-grid">
                <div class="field full">
                    <label for="medicine_id">{{ __('app.field.medicine') }} *</label>
                    <select id="medicine_id" name="medicine_id" required>
                        <option value="">{{ __('app.movement.type_or_select') }}</option>
                        @foreach ($medicines as $medicine)
                            <option value="{{ $medicine->id }}"
                                @selected((int) old('medicine_id', $selectedMedicine) === $medicine->id)>
                                {{ $medicine->name }} ({{ $medicine->unit }})
                            </option>
                        @endforeach
                    </select>
                    @error('medicine_id') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="batch_number">{{ __('app.field.batch_number') }} *</label>
                    <input type="text" id="batch_number" name="batch_number" value="{{ old('batch_number') }}" required>
                    <div class="muted" style="font-size: 12px">{{ __('app.movement.batch_number_hint') }}</div>
                    @error('batch_number') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="quantity">{{ __('app.movement.quantity_received') }} *</label>
                    <input type="number" min="1" id="quantity" name="quantity" value="{{ old('quantity', 1) }}" required>
                    @error('quantity') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="expiry_date">{{ __('app.field.expiry_date') }} *</label>
                    <input type="date" id="expiry_date" name="expiry_date" value="{{ old('expiry_date') }}" required>
                    @error('expiry_date') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="purchase_price">{{ __('app.field.purchase_price') }}</label>
                    <input type="number" step="0.01" min="0" id="purchase_price" name="purchase_price" value="{{ old('purchase_price') }}">
                    @error('purchase_price') <div class="error">{{ $message }}</div> @enderror
                </div>
            </div>

            <button type="submit" class="btn">{{ __('app.movement.receive_button') }}</button>
            <a href="{{ route('movements.index') }}" class="btn secondary">{{ __('app.action.cancel') }}</a>
        </div>
    </form>
@endsection
