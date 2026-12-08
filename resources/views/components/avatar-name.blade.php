{{-- Nama dengan avatar inisial. Pakai: <x-avatar-name :name="$p->nama" :sub="$p->no_rm" :href="route(...)" /> --}}
@props(['name', 'sub' => null, 'href' => null, 'size' => 'sm'])
@php
  $kata = preg_split('/\s+/', trim(preg_replace('/^(drg|dr)\.?\s+/i', '', (string) $name)));
  $inisial = mb_strtoupper(mb_substr($kata[0] ?? '', 0, 1).mb_substr($kata[1] ?? '', 0, 1));
  $besar = in_array($size, ['lg', 'xl'], true);
@endphp
<div class="avatar-name d-flex align-items-center gap-2">
  <span class="avatar avatar-{{ $size }} bg-teal-lt text-teal fw-semibold">{{ $inisial ?: '?' }}</span>
  <div class="lh-sm">
    @if($href)
      <a href="{{ $href }}" class="{{ $besar ? 'h3' : 'fw-medium' }} text-reset text-decoration-none">{{ $name }}</a>
    @else
      <div class="{{ $besar ? 'h3 mb-0' : 'fw-medium' }}">{{ $name }}</div>
    @endif
    @if($sub)<div class="text-secondary small">{{ $sub }}</div>@endif
  </div>
</div>
