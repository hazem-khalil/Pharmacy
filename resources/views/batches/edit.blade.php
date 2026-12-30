@extends('layouts.app')

@section('title', __('app.batch.edit_title'))

@section('content')
    <div class="page-head">
        <h1>{{ __('app.batch.edit_title') }}</h1>
        <a href="{{ route('batches.index') }}" class="btn secondary">{{ __('app.action.back') }}</a>
    </div>

    @include('batches._form', ['batch' => $batch, 'medicines' => $medicines])
@endsection
