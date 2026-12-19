@extends('layouts.app')
@section('title', $idea->title)
@section('content')
@php $user = auth()->user(); @endphp
<div class="row g-4">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-start mb-2">
            <h1 class="h3">{{ $idea->title }}</h1>
            @include('partials.status', ['idea' => $idea])
        </div>
        <p class="text-secondary">{{ $idea->user->name }} · {{ $idea->category?->name }} · {{ $idea->created_at->format('Y-m-d') }}</p>
        <div class="panel mb-3"><div class="panel-body">
            <p class="fw-bold">{{ $idea->summary }}</p>
            <p style="white-space:pre-line">{{ $idea->description }}</p>
            @if($idea->benefits)
                <h2 class="h6">{{ __('Expected benefits') }}</h2>
                <p class="mb-0" style="white-space:pre-line">{{ $idea->benefits }}</p>
            @endif
        </div></div>

        <div class="d-flex gap-2 mb-4">
            @if($idea->user_id === $user->id && $idea->isEditable())
                <a class="btn btn-ink btn-sm" href="{{ route('ideas.edit', $idea) }}">{{ __('Edit') }}</a>
            @endif
            @if($user->isAdmin() || ($idea->user_id === $user->id && $idea->status === 'submitted'))
                <form method="POST" action="{{ route('ideas.destroy', $idea) }}" onsubmit="return confirm('{{ __('Delete this idea?') }}')">@csrf @method('DELETE')
                    <button class="btn btn-outline-danger btn-sm">{{ __('Delete') }}</button>
                </form>
            @endif
            @if($idea->project)
                <a class="btn btn-accent btn-sm" href="{{ route('projects.show', $idea->project) }}">{{ __('Open project') }}</a>
            @elseif($user->isStaff() && $idea->status === 'approved')
                <form method="POST" action="{{ route('ideas.incubate', $idea) }}">@csrf
                    <button class="btn btn-accent btn-sm">{{ __('Start incubation') }}</button>
                </form>
            @endif
        </div>

        <h2 class="h5">{{ __('Review history') }}</h2>
        @forelse($idea->reviews as $r)
            <div class="panel mb-2"><div class="panel-body">
                <div class="d-flex justify-content-between">
                    <strong>{{ $r->reviewer->name }}</strong>
                    <span class="small text-secondary">{{ $r->created_at->format('Y-m-d H:i') }}</span>
                </div>
                <div class="small mb-1">{{ __('status_'.$r->decision) }}@if($r->score) · {{ __('Score') }}: {{ $r->score }}/10 @endif</div>
                @if($r->comment)<div style="white-space:pre-line">{{ $r->comment }}</div>@endif
            </div></div>
        @empty
            <p class="text-secondary">{{ __('No review yet.') }}</p>
        @endforelse
    </div>

    @if($user->isStaff())
    <div class="col-lg-4">
        <div class="panel"><div class="panel-head">{{ __('Review this idea') }}</div><div class="panel-body">
            <form method="POST" action="{{ route('ideas.review', $idea) }}">@csrf
                <div class="mb-3">
                    <label class="form-label" for="decision">{{ __('Decision') }}</label>
                    <select id="decision" name="decision" class="form-select">
                        @foreach(['under_review', 'needs_revision', 'approved', 'rejected'] as $d)
                            <option value="{{ $d }}" @selected(old('decision') === $d)>{{ __('status_'.$d) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="score">{{ __('Score (1–10)') }}</label>
                    <input id="score" type="number" min="1" max="10" name="score" value="{{ old('score') }}" class="form-control @error('score') is-invalid @enderror">
                    @error('score')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                @include('partials.field', ['name' => 'comment', 'type' => 'textarea', 'rows' => 4, 'label' => __('Comment')])
                <button class="btn btn-ink w-100">{{ __('Save review') }}</button>
            </form>
        </div></div>
    </div>
    @endif
</div>
@endsection
