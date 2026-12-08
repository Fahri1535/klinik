{{-- Pintasan dashboard. Pakai: <x-quick-link :href="route('visits.index')" icon="clipboard-list" title="Kunjungan" desc="Pantau antrian" tone="teal" /> --}}
@props(['href', 'icon', 'title', 'desc' => null, 'tone' => 'teal'])
<a href="{{ $href }}" class="quick-link tone-{{ $tone }}">
  <span class="stat-icon"><i class="ti ti-{{ $icon }}"></i></span>
  <span class="quick-text">
    <span class="quick-title">{{ $title }}</span>
    @if($desc)<span class="quick-desc">{{ $desc }}</span>@endif
  </span>
  <span class="quick-arrow" aria-hidden="true"><i class="ti ti-chevron-right"></i></span>
</a>
