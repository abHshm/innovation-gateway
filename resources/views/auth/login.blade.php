@extends('layouts.app')
@section('title', __('Log in'))
@section('content')
<div class="row justify-content-center"><div class="col-md-5">
    <div class="panel"><div class="panel-head">{{ __('Log in') }}</div><div class="panel-body">
        <form method="POST" action="{{ route('login') }}">@csrf
            @include('partials.field', ['name' => 'email', 'type' => 'email', 'label' => __('Email'), 'required' => true])
            @include('partials.field', ['name' => 'password', 'type' => 'password', 'label' => __('Password'), 'required' => true])
            <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember" id="remember"><label class="form-check-label" for="remember">{{ __('Remember me') }}</label></div>
            <button class="btn btn-ink w-100">{{ __('Log in') }}</button>
        </form>
        <p class="mt-3 mb-0 small">{{ __("Don't have an account?") }} <a href="{{ route('register') }}">{{ __('Register') }}</a></p>
    </div></div>
</div></div>
@endsection
