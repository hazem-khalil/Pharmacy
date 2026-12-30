@extends('layouts.app')

@section('title', $medicine->name)

@section('content')
    <div class="page-head">
        <h1>{{ $medicine->name }}</h1>
        <div class="actions">
            <a href="{{ route('batches.create', ['medicine_id' => $medicine->id]) }}" class="btn">{{ __('app.medicine.add_batch') }}</a>
            <a href="{{ route('medicines.edit', $medicine) }}" class="btn secondary">{{ __('app.action.edit') }}</a>
            <a href="{{ route('medicines.index') }}" class="btn secondary">{{ __('app.action.back') }}</a>
        </div>
    </div>

    @php($stock = $medicine->totalStock())

    <div class="grid cols-4">
        <div class="card stat">
            <div class="label">{{ __('app.col.in_stock') }}</div>
            <div class="value">{{ $stock }} <span class="muted" style="font-size: 14px">{{ $medicine->unit }}</span></div>
        </div>
        <div class="card stat">
            <div class="label">{{ __('app.field.reorder_level') }}</div>
            <div class="value">{{ $medicine->reorder_level }}</div>
        </div>
        <div class="card stat">
            <div class="label">{{ __('app.col.price') }}</div>
            <div class="value">{{ number_format($medicine->price, 2) }}</div>
        </div>
        <div class="card stat">
            <div class="label">{{ __('app.medicine.batch_count') }}</div>
            <div class="value">{{ $medicine->batches->count() }}</div>
        </div>
    </div>

    <div class="card">
        <h2>{{ __('app.medicine.details') }}</h2>
        <table>
            <tbody>
                <tr><th style="width: 200px">{{ __('app.field.generic_name') }}</th><td>{{ $medicine->generic_name ?: '—' }}</td></tr>
                <tr><th>{{ __('app.field.brand') }}</th><td>{{ $medicine->brand ?: '—' }}</td></tr>
                <tr><th>{{ __('app.field.category') }}</th><td>{{ $medicine->category }}</td></tr>
                <tr><th>{{ __('app.field.barcode') }}</th><td>{{ $medicine->barcode ?: '—' }}</td></tr>
                <tr><th>{{ __('app.field.unit') }}</th><td>{{ $medicine->unit }}</td></tr>
                <tr><th>{{ __('app.col.status') }}</th>
                    <td>
                        @if ($stock <= 0)
                            <span class="badge red">{{ __('app.status.out_of_stock') }}</span>
                        @elseif ($medicine->isLowStock())
                            <span class="badge amber">{{ __('app.status.low_stock') }}</span>
                        @else
                            <span class="badge green">{{ __('app.status.ok') }}</span>
                        @endif
                    </td>
                </tr>
                <tr><th>{{ __('app.field.description') }}</th><td>{{ $medicine->description ?: '—' }}</td></tr>
            </tbody>
        </table>
    </div>

    <div class="card" style="padding: 0">
        <div style="padding: 16px 20px">
            <h2 style="margin: 0">{{ __('app.medicine.stock_batches') }}</h2>
        </div>
        @if ($medicine->batches->isEmpty())
            <div class="empty">{{ __('app.medicine.no_batches') }}</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>{{ __('app.col.batch_no') }}</th>
                        <th>{{ __('app.col.quantity') }}</th>
                        <th>{{ __('app.col.expiry_date') }}</th>
                        <th>{{ __('app.col.purchase_price') }}</th>
                        <th>{{ __('app.col.status') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($medicine->batches as $batch)
                        <tr>
                            <td>{{ $batch->batch_number }}</td>
                            <td>{{ $batch->quantity }}</td>
                            <td>{{ $batch->expiry_date->format('d M Y') }}</td>
                            <td>{{ $batch->purchase_price !== null ? number_format($batch->purchase_price, 2) : '—' }}</td>
                            <td>
                                @if ($batch->isExpired())
                                    <span class="badge red">{{ __('app.status.expired') }}</span>
                                @elseif ($batch->expiry_date->diffInDays(now()) <= 30)
                                    <span class="badge amber">{{ __('app.status.expiring_soon') }}</span>
                                @else
                                    <span class="badge green">{{ __('app.status.valid') }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('batches.edit', $batch) }}" class="btn secondary sm">{{ __('app.action.edit') }}</a>
                                    <form class="inline" method="POST" action="{{ route('batches.destroy', $batch) }}"
                                          onsubmit="return confirm(@js(__('app.batch.confirm_delete')));">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn danger sm">{{ __('app.action.delete') }}</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
