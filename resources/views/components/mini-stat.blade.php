{{-- Kartu ringkasan kecil. Pakai: <x-mini-stat label="Total Pasien" :value="12" icon="users" tone="teal" /> --}}
@props(['label', 'value', 'icon' => 'chart-bar', 'tone' => 'teal', 'note' => null])
<div class="card card-sm mini-stat h-100">
  <div class="card-body">
    <div class="row align-items-center g-3">
      <div class="col-auto">
        <span class="avatar bg-{{ $tone }}-lt text-{{ $tone }}"><i class="ti ti-{{ $icon }} fs-2"></i></span>
      </div>
      <div class="col">
        <div class="subheader">{{ $label }}</div>
        <div class="h2 mb-0">{{ $value }}</div>
        @if($note)<div class="text-secondary small">{{ $note }}</div>@endif
      </div>
    </div>
  </div>
</div>
