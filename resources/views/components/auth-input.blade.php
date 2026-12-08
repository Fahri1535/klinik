{{-- Input halaman login/daftar: <x-auth-input name="email" label="Email" icon="mail" type="email" placeholder="..." required /> --}}
@props(['name', 'label', 'icon', 'type' => 'text', 'placeholder' => null, 'help' => null, 'required' => false])
<div class="mb-3">
  <label class="form-label {{ $required ? 'required' : '' }}" for="{{ $name }}">{{ $label }}</label>
  <div class="auth-input">
    <i class="ti ti-{{ $icon }} auth-input-icon" aria-hidden="true"></i>
    <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}"
           value="{{ $type === 'password' ? '' : old($name) }}" placeholder="{{ $placeholder }}"
           {{ $attributes->merge(['class' => 'form-control' . ($errors->has($name) ? ' is-invalid' : '')]) }}>
    @if($type === 'password')
      <button type="button" class="auth-input-toggle" aria-label="Tampilkan password" title="Tampilkan password">
        <i class="ti ti-eye" aria-hidden="true"></i>
      </button>
    @endif
  </div>
  @if($help)<div class="form-hint">{{ $help }}</div>@endif
  @error($name)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
</div>
