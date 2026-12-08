@props(['text' => 'Belum ada data', 'icon' => 'inbox'])
<div class="empty py-4">
  <div class="empty-icon"><i class="ti ti-{{ $icon }} fs-1"></i></div>
  <p class="empty-title">{{ $text }}</p>
  @if(! $slot->isEmpty())
    <div class="empty-action">{{ $slot }}</div>
  @endif
</div>
