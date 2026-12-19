@extends('layouts.app')
@section('title', $event->exists ? __('Edit event') : __('New event'))
@section('content')
<div class="row justify-content-center"><div class="col-lg-8">
<div class="panel"><div class="panel-head">{{ $event->exists ? __('Edit event') : __('New event') }}</div><div class="panel-body">
    <form method="POST" action="{{ $event->exists ? route('events.update', $event) : route('events.store') }}">
        @csrf @if($event->exists) @method('PUT') @endif
        @include('partials.field', ['name' => 'title_ar', 'label' => __('Title (Arabic)'), 'value' => $event->title_ar, 'required' => true])
        @include('partials.field', ['name' => 'title_en', 'label' => __('Title (English)'), 'value' => $event->title_en])
        @include('partials.field', ['name' => 'description_ar', 'type' => 'textarea', 'label' => __('Description (Arabic)'), 'value' => $event->description_ar])
        @include('partials.field', ['name' => 'description_en', 'type' => 'textarea', 'label' => __('Description (English)'), 'value' => $event->description_en])
        @include('partials.field', ['name' => 'location', 'label' => __('Location'), 'value' => $event->location])
        @include('partials.field', ['name' => 'starts_at', 'type' => 'datetime-local', 'label' => __('Date and time'), 'value' => $event->starts_at?->format('Y-m-d\TH:i'), 'required' => true])
        @include('partials.field', ['name' => 'capacity', 'type' => 'number', 'label' => __('Capacity (leave empty for unlimited)'), 'value' => $event->capacity])
        <button class="btn btn-accent">{{ __('Save') }}</button>
        <a class="btn btn-link" href="{{ route('events.index') }}">{{ __('Cancel') }}</a>
    </form>
</div></div>
</div></div>
@endsection
