{{-- Tombol urutkan (hijau) di sebelah kiri tombol Cari. Pakai di dalam form pencarian:
     <x-sort-button :options="['nama' => 'Nama', 'tanggal' => 'Tanggal']" /> --}}
@props(['options'])
@php
  $kunciAktif = request('sort');
  $arahAktif  = request('dir') === 'desc' ? 'desc' : 'asc';
@endphp
@if($kunciAktif && isset($options[$kunciAktif]))
  <input type="hidden" name="sort" value="{{ $kunciAktif }}">
  <input type="hidden" name="dir" value="{{ $arahAktif }}">
@endif
<div class="dropdown sort-dropdown">
  <button type="button" class="btn btn-primary" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Urutkan">
    <i class="ti ti-arrows-sort me-1"></i>Urutkan
  </button>
  <div class="dropdown-menu dropdown-menu-end sort-menu">
    <div class="dropdown-header">Urutkan berdasarkan</div>
    @foreach($options as $kunci => $label)
      @php
        $aktif = $kunciAktif === $kunci;
        $next  = ($aktif && $arahAktif === 'asc') ? 'desc' : 'asc';
        $url   = request()->fullUrlWithQuery(['sort' => $kunci, 'dir' => $next, 'page' => null]);
      @endphp
      <a href="{{ $url }}" class="dropdown-item sort-item {{ $aktif ? 'active' : '' }}">
        <span>{{ $label }}</span>
        @if($aktif)
          <i class="ti {{ $arahAktif === 'asc' ? 'ti-sort-ascending' : 'ti-sort-descending' }} ms-auto"></i>
        @endif
      </a>
    @endforeach
  </div>
</div>
