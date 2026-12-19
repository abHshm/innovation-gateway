@extends('layouts.app')
@section('title', __('Partners'))
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">{{ __('Partners') }}</h1>
    @if(auth()->user()->isAdmin())<a class="btn btn-accent" href="{{ route('partners.create') }}">{{ __('Add partner') }}</a>@endif
</div>
<div class="row g-3">
    @forelse($partners as $p)
        <div class="col-md-6"><div class="panel panel-body h-100">
            <div class="d-flex justify-content-between">
                <strong>{{ $p->name }}</strong>
                <span class="badge text-bg-{{ $p->status === 'active' ? 'success' : 'secondary' }}">{{ __('partner_'.$p->status) }}</span>
            </div>
            <div class="small text-secondary">{{ __('type_'.$p->type) }} · {{ $p->projects_count }} {{ __('linked projects') }}</div>
            <p class="my-2">{{ $p->description }}</p>
            <div class="small">
                @if($p->contact_email)<a href="mailto:{{ $p->contact_email }}">{{ $p->contact_email }}</a>@endif
                @if($p->website) · <a href="{{ $p->website }}" target="_blank" rel="noopener">{{ __('Website') }}</a>@endif
            </div>
            @if(auth()->user()->isAdmin())
                <div class="d-flex gap-2 mt-3">
                    <a class="btn btn-sm btn-ink" href="{{ route('partners.edit', $p) }}">{{ __('Edit') }}</a>
                    <form method="POST" action="{{ route('partners.destroy', $p) }}" onsubmit="return confirm('{{ __('Delete this partner?') }}')">@csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">{{ __('Delete') }}</button>
                    </form>
                </div>
            @endif
        </div></div>
    @empty
        <p class="text-secondary">{{ __('No partners yet.') }}</p>
    @endforelse
</div>
@endsection
