@extends('layouts.app')
@section('title', __('Projects'))
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">{{ __('Projects') }}</h1>
    <form method="GET" class="d-flex gap-2">
        <select class="form-select" name="stage" onchange="this.form.submit()">
            <option value="">{{ __('All stages') }}</option>
            @foreach(\App\Models\Project::STAGES as $s)
                <option value="{{ $s }}" @selected(request('stage') === $s)>{{ __('stage_'.$s) }}</option>
            @endforeach
        </select>
    </form>
</div>
<div class="row g-3">
    @forelse($projects as $p)
        <div class="col-md-6"><div class="panel panel-body h-100">
            <a class="fw-bold fs-5" href="{{ route('projects.show', $p) }}">{{ $p->title }}</a>
            <div class="small text-secondary mb-2">{{ $p->owner->name }} · {{ $p->start_date?->format('Y-m-d') }}</div>
            <div class="stage-track mb-1">
                @foreach(\App\Models\Project::STAGES as $i => $s)<span class="{{ $i <= $p->stageIndex() ? 'on' : '' }}"></span>@endforeach
            </div>
            <div class="small">{{ __('stage_'.$p->stage) }}</div>
        </div></div>
    @empty
        <p class="text-secondary">{{ __('No projects yet. Approved ideas become projects once incubation starts.') }}</p>
    @endforelse
</div>
<div class="mt-3">{{ $projects->links() }}</div>
@endsection
