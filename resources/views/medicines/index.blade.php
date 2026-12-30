@extends('layouts.app')

@section('title', __('app.medicine.title'))

@section('content')
    <div class="page-head">
        <h1>{{ __('app.medicine.title') }}</h1>
        <a href="{{ route('medicines.create') }}" class="btn">{{ __('app.medicine.new') }}</a>
    </div>

    <div class="toolbar">
        <form method="GET" action="{{ route('medicines.index') }}">
            <input type="text" name="search" value="{{ $search }}" placeholder="{{ __('app.medicine.search_placeholder') }}">
            <button type="submit" class="btn secondary">{{ __('app.action.search') }}</button>
            @if ($search)
                <a href="{{ route('medicines.index') }}" class="btn secondary">{{ __('app.action.clear') }}</a>
            @endif
        </form>
    </div>

    <div class="card" style="padding: 0">
        @if ($medicines->isEmpty())
            <div class="empty">{{ __('app.medicine.none') }}</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>{{ __('app.col.name') }}</th>
                        <th>{{ __('app.col.category') }}</th>
                        <th>{{ __('app.col.unit') }}</th>
                        <th>{{ __('app.col.price') }}</th>
                        <th>{{ __('app.col.in_stock') }}</th>
                        <th>{{ __('app.col.status') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($medicines as $medicine)
                        @php($stock = (int) ($medicine->batches_sum_quantity ?? 0))
                        <tr>
                            <td>
                                <a href="{{ route('medicines.show', $medicine) }}">{{ $medicine->name }}</a>
                                @if ($medicine->generic_name)
                                    <div class="muted" style="font-size: 12px">{{ $medicine->generic_name }}</div>
                                @endif
                            </td>
                            <td>{{ $medicine->category }}</td>
                            <td class="muted">{{ $medicine->unit }}</td>
                            <td>{{ number_format($medicine->price, 2) }}</td>
                            <td>{{ $stock }}</td>
                            <td>
                                @if ($stock <= 0)
                                    <span class="badge red">{{ __('app.status.out_of_stock') }}</span>
                                @elseif ($medicine->isLowStock())
                                    <span class="badge amber">{{ __('app.status.low_stock') }}</span>
                                @else
                                    <span class="badge green">{{ __('app.status.ok') }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('medicines.show', $medicine) }}" class="btn secondary sm">{{ __('app.action.view') }}</a>
                                    <a href="{{ route('medicines.edit', $medicine) }}" class="btn secondary sm">{{ __('app.action.edit') }}</a>
                                    <form class="inline" method="POST" action="{{ route('medicines.destroy', $medicine) }}"
                                          onsubmit="return confirm(@js(__('app.medicine.confirm_delete')));">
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

    <div class="pagination">{{ $medicines->links() }}</div>
@endsection
