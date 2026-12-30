@extends('layouts.app')

@section('title', __('app.batch.title'))

@section('content')
    <div class="page-head">
        <h1>{{ __('app.batch.title') }}</h1>
        <a href="{{ route('batches.create') }}" class="btn">{{ __('app.batch.new') }}</a>
    </div>

    <div class="toolbar">
        <a href="{{ route('batches.index') }}" class="btn {{ $filter === '' ? '' : 'secondary' }}">{{ __('app.batch.all') }}</a>
        <a href="{{ route('batches.index', ['filter' => 'expiring']) }}" class="btn {{ $filter === 'expiring' ? '' : 'secondary' }}">{{ __('app.batch.expiring') }}</a>
        <a href="{{ route('batches.index', ['filter' => 'expired']) }}" class="btn {{ $filter === 'expired' ? '' : 'secondary' }}">{{ __('app.batch.expired') }}</a>
    </div>

    <div class="card" style="padding: 0">
        @if ($batches->isEmpty())
            <div class="empty">{{ __('app.batch.none') }}</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>{{ __('app.col.medicine') }}</th>
                        <th>{{ __('app.col.batch_no') }}</th>
                        <th>{{ __('app.col.quantity') }}</th>
                        <th>{{ __('app.col.expiry_date') }}</th>
                        <th>{{ __('app.col.purchase_price') }}</th>
                        <th>{{ __('app.col.status') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($batches as $batch)
                        <tr>
                            <td><a href="{{ route('medicines.show', $batch->medicine) }}">{{ $batch->medicine->name }}</a></td>
                            <td class="muted">{{ $batch->batch_number }}</td>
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

    <div class="pagination">{{ $batches->links() }}</div>
@endsection
