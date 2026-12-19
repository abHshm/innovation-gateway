@extends('layouts.app')
@section('title', __('Events'))
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">{{ __('Events') }}</h1>
    @if(auth()->user()->isAdmin())<a class="btn btn-accent" href="{{ route('events.create') }}">{{ __('New event') }}</a>@endif
</div>
<div class="row g-3 mb-4">
    @forelse($upcoming as $e)
        <div class="col-md-6"><div class="panel panel-body h-100">
            <div class="small text-secondary">{{ $e->starts_at->translatedFormat('l j F Y, H:i') }}</div>
            <a class="fw-bold fs-5" href="{{ route('events.show', $e) }}">{{ $e->title }}</a>
            <div class="small">{{ $e->location }}</div>
            <div class="small text-secondary mt-1">{{ $e->attendees_count }}@if($e->capacity) / {{ $e->capacity }}@endif {{ __('registered') }}</div>
        </div></div>
    @empty
        <p class="text-secondary">{{ __('No upcoming events yet.') }}</p>
    @endforelse
</div>
@if($past->count())
    <h2 class="h5">{{ __('Past events') }}</h2>
    <ul class="list-unstyled">
        @foreach($past as $e)<li><a href="{{ route('events.show', $e) }}">{{ $e->title }}</a> <span class="text-secondary small">{{ $e->starts_at->format('Y-m-d') }}</span></li>@endforeach
    </ul>
@endif
@endsection
