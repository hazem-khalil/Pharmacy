@extends('layouts.app')

@section('title', __('app.medicine.edit_title'))

@section('content')
    <div class="page-head">
        <h1>{{ __('app.medicine.edit_title') }}</h1>
        <a href="{{ route('medicines.index') }}" class="btn secondary">{{ __('app.action.back') }}</a>
    </div>

    @include('medicines._form', ['medicine' => $medicine])
@endsection
