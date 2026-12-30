@extends('layouts.app')

@section('title', __('app.movement.sell_title'))

@section('content')
    <div class="page-head">
        <h1>{{ __('app.movement.sell_title') }} <span class="muted" style="font-size: 14px">{{ __('app.movement.sell_subtitle') }}</span></h1>
        <a href="{{ route('movements.index') }}" class="btn secondary">{{ __('app.action.back') }}</a>
    </div>

    @php
        $batchesByMedicine = $medicines->mapWithKeys(fn ($medicine) => [
            $medicine->id => $medicine->batches->map(fn ($batch) => [
                'id' => $batch->id,
                'label' => __('app.movement.batch_label', [
                    'batch' => $batch->batch_number,
                    'left' => $batch->quantity,
                    'exp' => $batch->expiry_date->format('d M Y'),
                ]),
            ])->values(),
        ]);
    @endphp

    <form method="POST" action="{{ route('movements.sell.store') }}">
        @csrf

        <div class="card">
            <div class="form-grid">
                <div class="field full">
                    <label for="medicine_id">{{ __('app.field.medicine') }} *</label>
                    <select id="medicine_id" name="medicine_id" required>
                        <option value="">{{ __('app.movement.type_or_select') }}</option>
                        @foreach ($medicines as $medicine)
                            <option value="{{ $medicine->id }}"
                                @selected((int) old('medicine_id') === $medicine->id)>
                                {{ $medicine->name }} — {{ __('app.movement.in_stock', ['count' => $medicine->batches->sum('quantity'), 'unit' => $medicine->unit]) }}
                            </option>
                        @endforeach
                    </select>
                    @error('medicine_id') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="batch_id">{{ __('app.movement.batch_optional') }}</label>
                    <select id="batch_id" name="batch_id">
                        <option value="">{{ __('app.movement.any_batch') }}</option>
                    </select>
                    <div class="muted" style="font-size: 12px">{{ __('app.movement.batch_hint') }}</div>
                    @error('batch_id') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="quantity">{{ __('app.movement.quantity_sold') }} *</label>
                    <input type="number" min="1" id="quantity" name="quantity" value="{{ old('quantity', 1) }}" required>
                    @error('quantity') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="unit_price">{{ __('app.field.unit_price') }}</label>
                    <input type="number" step="0.01" min="0" id="unit_price" name="unit_price" value="{{ old('unit_price') }}"
                           placeholder="{{ __('app.movement.unit_price_placeholder') }}">
                    @error('unit_price') <div class="error">{{ $message }}</div> @enderror
                </div>
            </div>

            <button type="submit" class="btn">{{ __('app.movement.sell_button') }}</button>
            <a href="{{ route('movements.index') }}" class="btn secondary">{{ __('app.action.cancel') }}</a>
        </div>
    </form>

    <script>
        const batchesByMedicine = @json($batchesByMedicine);
        const anyBatchLabel = @json(__('app.movement.any_batch'));
        const medicineSelect = document.getElementById('medicine_id');
        const batchSelect = document.getElementById('batch_id');

        function refreshBatches() {
            const list = batchesByMedicine[medicineSelect.value] || [];
            batchSelect.innerHTML = '';
            const anyOption = document.createElement('option');
            anyOption.value = '';
            anyOption.textContent = anyBatchLabel;
            batchSelect.appendChild(anyOption);
            list.forEach(function (batch) {
                const option = document.createElement('option');
                option.value = batch.id;
                option.textContent = batch.label;
                batchSelect.appendChild(option);
            });
            batchSelect.disabled = list.length === 0;
        }

        medicineSelect.addEventListener('change', refreshBatches);
        refreshBatches();
    </script>
@endsection
