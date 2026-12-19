@extends('layouts.app')
@section('title', $event->title)
@section('content')
<div class="row justify-content-center"><div class="col-lg-8">
<div class="panel"><div class="panel-body">
    <div class="small text-secondary">{{ $event->starts_at->translatedFormat('l j F Y, H:i') }} · {{ $event->location }}</div>
    <h1 class="h3">{{ $event->title }}</h1>
    <p style="white-space:pre-line">{{ $event->description }}</p>
    <p class="text-secondary">{{ $event->attendees_count }}@if($event->capacity) / {{ $event->capacity }}@endif {{ __('registered') }}</p>

    @if($event->starts_at->isFuture())
        @if($registered)
            <form method="POST" action="{{ route('events.unregister', $event) }}" class="d-inline">@csrf @method('DELETE')
                <button class="btn btn-outline-dark">{{ __('Cancel registration') }}</button>
            </form>
        @else
            <form method="POST" action="{{ route('events.register', $event) }}" class="d-inline">@csrf
                <button class="btn btn-accent">{{ __('Register for this event') }}</button>
            </form>
        @endif
    @endif

    @if(auth()->user()->isAdmin())
        <div class="mt-4 pt-3 border-top d-flex gap-2">
            <a class="btn btn-ink btn-sm" href="{{ route('events.edit', $event) }}">{{ __('Edit') }}</a>
            <a class="btn btn-outline-dark btn-sm" href="{{ route('events.attendees', $event) }}">{{ __('Attendees') }}</a>
            <form method="POST" action="{{ route('events.destroy', $event) }}" onsubmit="return confirm('{{ __('Delete this event?') }}')">@csrf @method('DELETE')
                <button class="btn btn-outline-danger btn-sm">{{ __('Delete') }}</button>
            </form>
        </div>
    @endif
</div></div>
</div></div>
@endsection
