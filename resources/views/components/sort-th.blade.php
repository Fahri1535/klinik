{{-- Header kolom yang bisa diurutkan (server). Pakai: <x-sort-th key="nama">Nama</x-sort-th> --}}
@props(['key'])
@php
  $aktif = request('sort') === $key;
  $arah  = $aktif ? (request('dir') === 'desc' ? 'desc' : 'asc') : null;
  $next  = $arah === 'asc' ? 'desc' : 'asc';
  $url   = request()->fullUrlWithQuery(['sort' => $key, 'dir' => $next, 'page' => null]);
  $ikon  = $arah === 'asc' ? 'ti-arrow-up' : ($arah === 'desc' ? 'ti-arrow-down' : 'ti-arrows-sort');
@endphp
<th {{ $attributes->merge(['class' => 'th-sort'.($aktif ? ' is-sorted' : '')]) }}
    @if($aktif) aria-sort="{{ $arah === 'asc' ? 'ascending' : 'descending' }}" @endif>
  <a href="{{ $url }}" class="sort-link" title="Urutkan {{ $slot }}">
    <span>{{ $slot }}</span><i class="ti {{ $ikon }} sort-ico"></i>
  </a>
</th>
