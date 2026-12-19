@extends('layouts.app')
@section('title', __('Attendees'))
@section('content')
<h1 class="h3">{{ $event->title }} — {{ __('Attendees') }}</h1>
<div class="panel mt-3"><table class="table mb-0">
    <thead><tr><th>{{ __('Full name') }}</th><th>{{ __('Email') }}</th><th>{{ __('Phone (optional)') }}</th></tr></thead>
    @forelse($attendees as $a)
        <tr><td>{{ $a->name }}</td><td>{{ $a->email }}</td><td>{{ $a->phone }}</td></tr>
    @empty
        <tr><td colspan="3" class="text-secondary">{{ __('Nobody has registered yet.') }}</td></tr>
    @endforelse
</table></div>
<a class="btn btn-link mt-2" href="{{ route('events.show', $event) }}">{{ __('Back') }}</a>
@endsection
