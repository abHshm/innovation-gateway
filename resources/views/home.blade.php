@extends('layouts.app')
@section('content')
<section class="py-4 mb-4">
    <h1 class="display-5 fw-bold mb-3" style="color:var(--ink);max-width:22ch">{{ __('From a first idea to a project that reaches the market.') }}</h1>
    <p class="fs-5 mb-4" style="max-width:60ch">{{ __('Submit your idea to the Innovation and Technology Transfer Center at the University of Aleppo, get expert review, and grow it with partners from industry and academia.') }}</p>
    @auth
        <a class="btn btn-accent btn-lg" href="{{ route('ideas.create') }}">{{ __('Submit an idea') }}</a>
    @else
        <a class="btn btn-accent btn-lg" href="{{ route('register') }}">{{ __('Create an account') }}</a>
        <a class="btn btn-outline-dark btn-lg" href="{{ route('login') }}">{{ __('Log in') }}</a>
    @endauth
</section>

<div class="pipeline mb-5">
    <div><div class="text-secondary small">1 · {{ __('Submit') }}</div><div class="stat">{{ $ideasCount }}</div><div>{{ __('ideas received') }}</div></div>
    <div><div class="text-secondary small">2 · {{ __('Review') }}</div><div class="fw-bold mt-2">{{ __('Scored by reviewers') }}</div><div class="small text-secondary">{{ __('Approve, revise or decline with comments') }}</div></div>
    <div><div class="text-secondary small">3 · {{ __('Incubate') }}</div><div class="stat">{{ $projectsCount }}</div><div>{{ __('projects in incubation') }}</div></div>
    <div><div class="text-secondary small">4 · {{ __('Partner') }}</div><div class="stat">{{ $partnersCount }}</div><div>{{ __('active partners') }}</div></div>
</div>

<h2 class="h4 mb-3">{{ __('Upcoming events') }}</h2>
<div class="row g-3">
    @forelse($events as $event)
        <div class="col-md-4">
            <div class="panel h-100"><div class="panel-body">
                <div class="small text-secondary">{{ $event->starts_at->translatedFormat('j F Y') }}</div>
                <div class="fw-bold">{{ $event->title }}</div>
                <div class="small">{{ $event->location }}</div>
            </div></div>
        </div>
    @empty
        <p class="text-secondary">{{ __('No upcoming events yet.') }}</p>
    @endforelse
</div>
@endsection
