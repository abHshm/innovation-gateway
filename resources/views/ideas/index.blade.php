@extends('layouts.app')
@section('title', auth()->user()->isStaff() ? __('All ideas') : __('My ideas'))
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">{{ auth()->user()->isStaff() ? __('All ideas') : __('My ideas') }}</h1>
    <a class="btn btn-accent" href="{{ route('ideas.create') }}">{{ __('Submit an idea') }}</a>
</div>

<form class="row g-2 mb-3" method="GET">
    <div class="col-md-4"><input class="form-control" name="q" value="{{ request('q') }}" placeholder="{{ __('Search by title') }}"></div>
    <div class="col-md-3">
        <select class="form-select" name="status">
            <option value="">{{ __('All statuses') }}</option>
            @foreach(\App\Models\Idea::STATUSES as $s)
                <option value="{{ $s }}" @selected(request('status') === $s)>{{ __('status_'.$s) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <select class="form-select" name="category_id">
            <option value="">{{ __('All categories') }}</option>
            @foreach($categories as $c)
                <option value="{{ $c->id }}" @selected(request('category_id') == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-ink w-100">{{ __('Filter') }}</button></div>
</form>

<div class="panel">
    <div class="table-responsive">
    <table class="table mb-0 align-middle">
        <thead><tr><th>{{ __('Title') }}</th><th>{{ __('Category') }}</th>@if(auth()->user()->isStaff())<th>{{ __('Innovator') }}</th>@endif<th>{{ __('Status') }}</th><th>{{ __('Submitted') }}</th></tr></thead>
        @forelse($ideas as $idea)
            <tr>
                <td><a href="{{ route('ideas.show', $idea) }}">{{ $idea->title }}</a></td>
                <td>{{ $idea->category?->name ?? '—' }}</td>
                @if(auth()->user()->isStaff())<td>{{ $idea->user->name }}</td>@endif
                <td>@include('partials.status', ['idea' => $idea])</td>
                <td class="text-secondary">{{ $idea->created_at->format('Y-m-d') }}</td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-secondary">{{ __('No ideas match your filters.') }}</td></tr>
        @endforelse
    </table>
    </div>
</div>
<div class="mt-3">{{ $ideas->links() }}</div>
@endsection
