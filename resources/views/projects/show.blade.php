@extends('layouts.app')
@section('title', $project->title)
@section('content')
@php $user = auth()->user(); @endphp
<div class="row g-4">
    <div class="col-lg-8">
        <h1 class="h3">{{ $project->title }}</h1>
        <p class="text-secondary">{{ $project->owner->name }} · {{ $project->start_date?->format('Y-m-d') }}
            @if($project->idea) · <a href="{{ route('ideas.show', $project->idea) }}">{{ __('Original idea') }}</a>@endif</p>
        <div class="stage-track mb-1">
            @foreach(\App\Models\Project::STAGES as $i => $s)<span class="{{ $i <= $project->stageIndex() ? 'on' : '' }}"></span>@endforeach
        </div>
        <div class="mb-3"><strong>{{ __('stage_'.$project->stage) }}</strong></div>
        <p>{{ $project->description }}</p>

        <h2 class="h5 mt-4">{{ __('Progress updates') }}</h2>
        <form method="POST" action="{{ route('projects.updates.store', $project) }}" class="mb-3">@csrf
            <textarea name="body" rows="2" class="form-control mb-2 @error('body') is-invalid @enderror" placeholder="{{ __('Share what changed since the last update') }}">{{ old('body') }}</textarea>
            @error('body')<div class="invalid-feedback d-block mb-2">{{ $message }}</div>@enderror
            <button class="btn btn-ink btn-sm">{{ __('Post update') }}</button>
        </form>
        @forelse($project->updates as $u)
            <div class="panel mb-2"><div class="panel-body">
                <div class="small text-secondary">{{ $u->user->name }} · {{ $u->created_at->format('Y-m-d H:i') }}</div>
                <div style="white-space:pre-line">{{ $u->body }}</div>
            </div></div>
        @empty
            <p class="text-secondary">{{ __('No updates yet.') }}</p>
        @endforelse
    </div>
    <div class="col-lg-4">
        @if($user->isStaff())
        <div class="panel mb-3"><div class="panel-head">{{ __('Change stage') }}</div><div class="panel-body">
            <form method="POST" action="{{ route('projects.stage', $project) }}" class="d-flex gap-2">@csrf @method('PATCH')
                <select name="stage" class="form-select">
                    @foreach(\App\Models\Project::STAGES as $s)
                        <option value="{{ $s }}" @selected($project->stage === $s)>{{ __('stage_'.$s) }}</option>
                    @endforeach
                </select>
                <button class="btn btn-ink">{{ __('Save') }}</button>
            </form>
        </div></div>
        @endif
        <div class="panel"><div class="panel-head">{{ __('Partners') }}</div><div class="panel-body">
            @forelse($project->partners as $pt)
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span>{{ $pt->name }}</span>
                    @if($user->isStaff())
                    <form method="POST" action="{{ route('projects.partners.detach', [$project, $pt]) }}">@csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">{{ __('Remove') }}</button>
                    </form>
                    @endif
                </div>
            @empty
                <p class="text-secondary">{{ __('No partners linked yet.') }}</p>
            @endforelse
            @if($user->isStaff() && $allPartners->count())
                <form method="POST" action="{{ route('projects.partners.attach', $project) }}" class="d-flex gap-2 mt-3">@csrf
                    <select name="partner_id" class="form-select">
                        @foreach($allPartners as $pt)<option value="{{ $pt->id }}">{{ $pt->name }}</option>@endforeach
                    </select>
                    <button class="btn btn-accent">{{ __('Link') }}</button>
                </form>
            @endif
        </div></div>
    </div>
</div>
@endsection
