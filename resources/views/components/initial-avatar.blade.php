{{-- Avatar inisial saja (tanpa nama). Pakai: <x-initial-avatar :name="$p->nama" size="lg" class="entity-avatar" /> --}}
@props(['name', 'size' => 'lg'])
@php
  $kata = preg_split('/\s+/', trim(preg_replace('/^(drg|dr)\.?\s+/i', '', (string) $name)));
  $inisial = mb_strtoupper(mb_substr($kata[0] ?? '', 0, 1).mb_substr($kata[1] ?? '', 0, 1));
@endphp
<span {{ $attributes->merge(['class' => "avatar avatar-{$size} bg-teal-lt text-teal fw-semibold"]) }}>{{ $inisial ?: '?' }}</span>
