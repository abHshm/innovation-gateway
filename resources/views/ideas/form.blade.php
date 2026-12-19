@extends('layouts.app')
@section('title', $idea->exists ? __('Edit idea') : __('Submit an idea'))
@section('content')
<div class="row justify-content-center"><div class="col-lg-8">
<div class="panel"><div class="panel-head">{{ $idea->exists ? __('Edit idea') : __('Submit an idea') }}</div><div class="panel-body">
    <form method="POST" action="{{ $idea->exists ? route('ideas.update', $idea) : route('ideas.store') }}">
        @csrf @if($idea->exists) @method('PUT') @endif
        @include('partials.field', ['name' => 'title', 'label' => __('Idea title'), 'value' => $idea->title, 'required' => true])
        <div class="mb-3">
            <label class="form-label" for="category_id">{{ __('Category') }}</label>
            <select id="category_id" name="category_id" class="form-select">
                <option value="">—</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" @selected(old('category_id', $idea->category_id) == $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        @include('partials.field', ['name' => 'summary', 'type' => 'textarea', 'rows' => 2, 'label' => __('Short summary (max 500 characters)'), 'value' => $idea->summary])
        @include('partials.field', ['name' => 'description', 'type' => 'textarea', 'rows' => 6, 'label' => __('Describe the idea and the problem it solves'), 'value' => $idea->description])
        @include('partials.field', ['name' => 'benefits', 'type' => 'textarea', 'rows' => 3, 'label' => __('Expected benefits'), 'value' => $idea->benefits])
        <button class="btn btn-accent">{{ $idea->exists ? __('Save and resubmit') : __('Submit idea') }}</button>
        <a class="btn btn-link" href="{{ route('ideas.index') }}">{{ __('Cancel') }}</a>
    </form>
</div></div>
</div></div>
@endsection
