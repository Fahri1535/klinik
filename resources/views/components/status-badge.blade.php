@props(['status'])
@php
  $map = [
    'menunggu'  => 'bg-yellow-lt',
    'diperiksa' => 'bg-blue-lt',
    'selesai'   => 'bg-green-lt',
    'batal'     => 'bg-red-lt',
  ];
@endphp
<span class="badge {{ $map[$status] ?? 'bg-secondary-lt' }}">{{ ucfirst($status) }}</span>
