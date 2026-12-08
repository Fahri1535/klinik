{{-- Input biasa : <x-form-field name="nama" label="Nama" :value="$p->nama ?? null" required />
     Select/textarea: isi slot dengan elemen sendiri (beri class form-control / form-select). --}}
@props(['name', 'label', 'type' => 'text', 'value' => null, 'required' => false, 'help' => null])
<div class="mb-3">
  <label class="form-label {{ $required ? 'required' : '' }}" for="{{ $name }}">{{ $label }}</label>
  @if(! $slot->isEmpty())
    {{ $slot }}
  @else
    <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}"
           value="{{ $type === 'password' ? '' : old($name, $value) }}"
           {{ $attributes->merge(['class' => 'form-control' . ($errors->has($name) ? ' is-invalid' : '')]) }}>
  @endif
  @if($help)<div class="form-hint">{{ $help }}</div>@endif
  @error($name)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
</div>
