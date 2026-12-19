@extends('layouts.app')
@section('title', __('Register'))
@section('content')
<div class="row justify-content-center"><div class="col-md-6">
    <div class="panel"><div class="panel-head">{{ __('Create an account') }}</div><div class="panel-body">
        <form method="POST" action="{{ route('register') }}">@csrf
            @include('partials.field', ['name' => 'name', 'label' => __('Full name'), 'required' => true])
            @include('partials.field', ['name' => 'email', 'type' => 'email', 'label' => __('Email'), 'required' => true])
            @include('partials.field', ['name' => 'phone', 'label' => __('Phone (optional)')])
            @include('partials.field', ['name' => 'password', 'type' => 'password', 'label' => __('Password'), 'required' => true])
            @include('partials.field', ['name' => 'password_confirmation', 'type' => 'password', 'label' => __('Confirm password'), 'required' => true])
            <button class="btn btn-ink w-100">{{ __('Register') }}</button>
        </form>
    </div></div>
</div></div>
@endsection
