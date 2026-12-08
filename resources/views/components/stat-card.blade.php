@props(['label', 'value', 'icon' => null, 'note' => null, 'tone' => 'teal', 'size' => null])
<div class="card stat-card tone-{{ $tone }}">
  <div class="card-body">
    <div class="d-flex align-items-center gap-3">
      @if($icon)
        <span class="stat-icon tone-{{ $tone }}"><i class="ti ti-{{ $icon }}"></i></span>
      @endif
      <div>
        <div class="subheader">{{ $label }}</div>
        <div class="stat-value {{ $size === 'sm' ? 'is-sm' : '' }}">{{ $value }}</div>
        @if($note)<div class="text-secondary small mt-1">{{ $note }}</div>@endif
      </div>
    </div>
  </div>
</div>
