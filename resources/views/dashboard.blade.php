@extends('layouts.app')
@section('title', __('Dashboard'))
@section('content')
<h1 class="h3 mb-4">{{ __('Welcome, :name', ['name' => auth()->user()->name]) }}</h1>

@if(auth()->user()->isStaff())
    <div class="row g-3 mb-4">
        @foreach(\App\Models\Idea::STATUSES as $s)
            <div class="col-6 col-md"><div class="panel panel-body">
                <div class="stat">{{ $byStatus[$s] ?? 0 }}</div>
                <a href="{{ route('ideas.index', ['status' => $s]) }}">{{ __('status_'.$s) }}</a>
            </div></div>
        @endforeach
    </div>
    <div class="row g-3">
        <div class="col-lg-7">
            <div class="panel">
                <div class="panel-head">{{ __('Waiting for review') }}</div>
                <table class="table mb-0">
                    @forelse($pending as $idea)
                        <tr>
                            <td><a href="{{ route('ideas.show', $idea) }}">{{ $idea->title }}</a><div class="small text-secondary">{{ $idea->user->name }}</div></td>
                            <td>@include('partials.status', ['idea' => $idea])</td>
                        </tr>
                    @empty
                        <tr><td class="text-secondary">{{ __('Nothing is waiting for review.') }}</td></tr>
                    @endforelse
                </table>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="panel mb-3">
                <div class="panel-head">{{ __('Projects by stage') }}</div>
                <ul class="list-group list-group-flush">
                    @foreach(\App\Models\Project::STAGES as $st)
                        <li class="list-group-item d-flex justify-content-between"><span>{{ __('stage_'.$st) }}</span><strong>{{ $byStage[$st] ?? 0 }}</strong></li>
                    @endforeach
                </ul>
            </div>
            <div class="panel panel-body d-flex justify-content-between"><span>{{ __('Registered users') }}</span><strong>{{ $usersCount }}</strong></div>
        </div>
    </div>
@else
    <div class="row g-3">
        <div class="col-lg-6">
            <div class="panel">
                <div class="panel-head d-flex justify-content-between">{{ __('My ideas') }} <a class="btn btn-sm btn-accent" href="{{ route('ideas.create') }}">{{ __('Submit an idea') }}</a></div>
                <table class="table mb-0">
                    @forelse($myIdeas as $idea)
                        <tr><td><a href="{{ route('ideas.show', $idea) }}">{{ $idea->title }}</a></td><td>@include('partials.status', ['idea' => $idea])</td></tr>
                    @empty
                        <tr><td class="text-secondary">{{ __('You have not submitted an idea yet.') }}</td></tr>
                    @endforelse
                </table>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="panel">
                <div class="panel-head">{{ __('My projects') }}</div>
                <table class="table mb-0">
                    @forelse($myProjects as $p)
                        <tr><td><a href="{{ route('projects.show', $p) }}">{{ $p->title }}</a></td><td>{{ __('stage_'.$p->stage) }}</td></tr>
                    @empty
                        <tr><td class="text-secondary">{{ __('Approved ideas appear here once they enter incubation.') }}</td></tr>
                    @endforelse
                </table>
            </div>
        </div>
    </div>
@endif

<h2 class="h5 mt-4 mb-3">{{ __('Upcoming events') }}</h2>
<div class="row g-3">
    @forelse($events as $event)
        <div class="col-md-4"><div class="panel panel-body">
            <div class="small text-secondary">{{ $event->starts_at->translatedFormat('j F Y, H:i') }}</div>
            <a class="fw-bold" href="{{ route('events.show', $event) }}">{{ $event->title }}</a>
        </div></div>
    @empty
        <p class="text-secondary">{{ __('No upcoming events yet.') }}</p>
    @endforelse
</div>
@endsection
