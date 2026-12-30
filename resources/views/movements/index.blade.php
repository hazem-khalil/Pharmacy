@extends('layouts.app')

@section('title', __('app.movement.title'))

@section('content')
    <div class="page-head">
        <h1>{{ __('app.movement.title') }}</h1>
        <div class="actions">
            <a href="{{ route('movements.sell') }}" class="btn">{{ __('app.movement.sell') }}</a>
            <a href="{{ route('movements.receive') }}" class="btn">{{ __('app.movement.receive') }}</a>
        </div>
    </div>

    <div class="toolbar">
        <a href="{{ route('movements.index') }}" class="btn {{ $type === '' ? '' : 'secondary' }}">{{ __('app.movement.all') }}</a>
        <a href="{{ route('movements.index', ['type' => 'in']) }}" class="btn {{ $type === 'in' ? '' : 'secondary' }}">{{ __('app.movement.incoming') }}</a>
        <a href="{{ route('movements.index', ['type' => 'out']) }}" class="btn {{ $type === 'out' ? '' : 'secondary' }}">{{ __('app.movement.outgoing') }}</a>
        <form method="GET" action="{{ route('movements.index') }}">
            @if ($type)
                <input type="hidden" name="type" value="{{ $type }}">
            @endif
            <input type="text" name="search" value="{{ $search }}" placeholder="{{ __('app.movement.search_placeholder') }}">
            <button type="submit" class="btn secondary">{{ __('app.action.search') }}</button>
        </form>
    </div>

    <div class="card" style="padding: 0">
        @if ($movements->isEmpty())
            <div class="empty">{{ __('app.movement.none') }}</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>{{ __('app.col.date') }}</th>
                        <th>{{ __('app.col.type') }}</th>
                        <th>{{ __('app.col.medicine') }}</th>
                        <th>{{ __('app.col.batch') }}</th>
                        <th>{{ __('app.col.quantity') }}</th>
                        <th>{{ __('app.col.unit_price') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($movements as $movement)
                        <tr>
                            <td class="muted">{{ $movement->created_at->format('d M Y H:i') }}</td>
                            <td>
                                @if ($movement->type === 'in')
                                    <span class="badge green">{{ __('app.movement.incoming') }}</span>
                                @else
                                    <span class="badge red">{{ __('app.movement.outgoing') }}</span>
                                @endif
                            </td>
                            <td><a href="{{ route('medicines.show', $movement->medicine) }}">{{ $movement->medicine->name }}</a></td>
                            <td class="muted">{{ $movement->batch->batch_number ?? $movement->reference ?? '—' }}</td>
                            <td>
                                @if ($movement->type === 'in')
                                    <span style="color: var(--success); font-weight: 600">+{{ $movement->quantity }}</span>
                                @else
                                    <span style="color: var(--danger); font-weight: 600">-{{ $movement->quantity }}</span>
                                @endif
                            </td>
                            <td>{{ $movement->unit_price !== null ? number_format($movement->unit_price, 2) : '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <div class="pagination">{{ $movements->links() }}</div>
@endsection
