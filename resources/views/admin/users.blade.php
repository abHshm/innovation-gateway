@extends('layouts.app')
@section('title', __('Users'))
@section('content')
<h1 class="h3 mb-3">{{ __('Users') }}</h1>
<div class="panel"><div class="table-responsive"><table class="table mb-0 align-middle">
    <thead><tr><th>{{ __('Full name') }}</th><th>{{ __('Email') }}</th><th>{{ __('Role') }}</th></tr></thead>
    @foreach($users as $u)
        <tr>
            <td>{{ $u->name }}</td><td>{{ $u->email }}</td>
            <td>
                <form method="POST" action="{{ route('users.update', $u) }}" class="d-flex gap-2">@csrf @method('PATCH')
                    <select name="role" class="form-select form-select-sm" style="max-width:12rem">
                        @foreach(\App\Models\User::ROLES as $r)<option value="{{ $r }}" @selected($u->role === $r)>{{ __('role_'.$r) }}</option>@endforeach
                    </select>
                    <button class="btn btn-sm btn-ink">{{ __('Save') }}</button>
                </form>
            </td>
        </tr>
    @endforeach
</table></div></div>
<div class="mt-3">{{ $users->links() }}</div>
@endsection
