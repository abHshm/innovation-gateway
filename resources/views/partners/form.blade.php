@extends('layouts.app')
@section('title', $partner->exists ? __('Edit partner') : __('Add partner'))
@section('content')
<div class="row justify-content-center"><div class="col-lg-7">
<div class="panel"><div class="panel-head">{{ $partner->exists ? __('Edit partner') : __('Add partner') }}</div><div class="panel-body">
    <form method="POST" action="{{ $partner->exists ? route('partners.update', $partner) : route('partners.store') }}">
        @csrf @if($partner->exists) @method('PUT') @endif
        @include('partials.field', ['name' => 'name', 'label' => __('Name'), 'value' => $partner->name, 'required' => true])
        <div class="mb-3">
            <label class="form-label" for="type">{{ __('Type') }}</label>
            <select id="type" name="type" class="form-select">
                @foreach(\App\Models\Partner::TYPES as $t)<option value="{{ $t }}" @selected(old('type', $partner->type) === $t)>{{ __('type_'.$t) }}</option>@endforeach
            </select>
        </div>
        @include('partials.field', ['name' => 'contact_email', 'type' => 'email', 'label' => __('Email'), 'value' => $partner->contact_email])
        @include('partials.field', ['name' => 'website', 'type' => 'url', 'label' => __('Website'), 'value' => $partner->website])
        @include('partials.field', ['name' => 'description', 'type' => 'textarea', 'label' => __('Description'), 'value' => $partner->description])
        <div class="mb-3">
            <label class="form-label" for="status">{{ __('Status') }}</label>
            <select id="status" name="status" class="form-select">
                @foreach(['active', 'inactive'] as $s)<option value="{{ $s }}" @selected(old('status', $partner->status ?? 'active') === $s)>{{ __('partner_'.$s) }}</option>@endforeach
            </select>
        </div>
        <button class="btn btn-accent">{{ __('Save') }}</button>
        <a class="btn btn-link" href="{{ route('partners.index') }}">{{ __('Cancel') }}</a>
    </form>
</div></div>
</div></div>
@endsection
