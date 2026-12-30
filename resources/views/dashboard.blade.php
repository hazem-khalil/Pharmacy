@extends('layouts.app')

@section('title', __('app.dashboard.title'))

@section('content')
    <h1>{{ __('app.dashboard.heading') }}</h1>

    <div class="grid cols-4">
        <div class="card stat">
            <div class="label">{{ __('app.dashboard.medicines') }}</div>
            <div class="value">{{ $stats['medicines'] }}</div>
        </div>
        <div class="card stat">
            <div class="label">{{ __('app.dashboard.total_units') }}</div>
            <div class="value">{{ number_format($stats['total_stock']) }}</div>
        </div>
        <div class="card stat">
            <div class="label">{{ __('app.dashboard.low_stock') }}</div>
            <div class="value" style="color: var(--warning)">{{ $stats['low_stock'] }}</div>
        </div>
        <div class="card stat">
            <div class="label">{{ __('app.dashboard.expiring_expired') }}</div>
            <div class="value" style="color: var(--danger)">{{ $stats['expiring_soon'] }} / {{ $stats['expired'] }}</div>
        </div>
    </div>

    <div class="grid" style="grid-template-columns: 1fr 1fr;">
        <div class="card">
            <h2>{{ __('app.dashboard.low_stock_medicines') }}</h2>
            @if ($lowStock->isEmpty())
                <p class="muted">{{ __('app.dashboard.all_above') }}</p>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>{{ __('app.col.medicine') }}</th>
                            <th>{{ __('app.col.in_stock') }}</th>
                            <th>{{ __('app.col.reorder_at') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($lowStock as $medicine)
                            <tr>
                                <td><a href="{{ route('medicines.show', $medicine) }}">{{ $medicine->name }}</a></td>
                                <td><span class="badge amber">{{ $medicine->batches_sum_quantity ?? 0 }}</span></td>
                                <td class="muted">{{ $medicine->reorder_level }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        <div class="card">
            <h2>{{ __('app.dashboard.expiring_within') }}</h2>
            @if ($expiringBatches->isEmpty())
                <p class="muted">{{ __('app.dashboard.no_expiring') }}</p>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>{{ __('app.col.medicine') }}</th>
                            <th>{{ __('app.col.batch') }}</th>
                            <th>{{ __('app.col.expiry') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($expiringBatches as $batch)
                            <tr>
                                <td>{{ $batch->medicine->name }}</td>
                                <td class="muted">{{ $batch->batch_number }}</td>
                                <td><span class="badge amber">{{ $batch->expiry_date->format('d M Y') }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
@endsection
