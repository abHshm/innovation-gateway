@php $name = $name ?? ''; $type = $type ?? 'text'; $value = old($name, $value ?? ''); @endphp
<div class="mb-3">
    <label for="{{ $name }}" class="form-label">{{ $label }}</label>
    @if($type === 'textarea')
        <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $rows ?? 4 }}" class="form-control @error($name) is-invalid @enderror">{{ $value }}</textarea>
    @else
        <input id="{{ $name }}" type="{{ $type }}" name="{{ $name }}" value="{{ $type === 'password' ? '' : $value }}" class="form-control @error($name) is-invalid @enderror" @if(!empty($required)) required @endif>
    @endif
    @error($name)<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
