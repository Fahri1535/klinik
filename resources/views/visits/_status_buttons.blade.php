{{-- Tombol ubah status sesuai role. Variabel: $visit, $kecil (bool: tampil ikon saja di tabel) --}}
@foreach($visit->statusTujuan(auth()->user()) as $tujuan)
  @php $batal = $tujuan === 'batal'; $judul = $batal ? 'Batalkan' : 'Tandai diperiksa'; @endphp
  @if($batal)
    @if($kecil ?? false)
      <button type="button" class="btn btn-sm btn-icon btn-outline-danger" title="{{ $judul }}" aria-label="{{ $judul }}"
              data-bs-toggle="modal" data-bs-target="#batal-{{ $visit->id }}"><i class="ti ti-x"></i></button>
    @else
      <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#batal-{{ $visit->id }}">{{ $judul }}</button>
    @endif
    @continue
  @endif
  <form method="POST" action="{{ route('visits.status', $visit) }}" class="d-inline">
    @csrf
    @method('PATCH')
    <input type="hidden" name="status" value="{{ $tujuan }}">
    @if($kecil ?? false)
      <button type="submit" class="btn btn-sm btn-icon {{ $batal ? 'btn-outline-danger' : '' }}" title="{{ $judul }}" aria-label="{{ $judul }}">
        <i class="ti ti-{{ $batal ? 'x' : 'player-play' }}"></i>
      </button>
    @else
      <button type="submit" class="btn {{ $batal ? 'btn-outline-danger' : '' }}">{{ $judul }}</button>
    @endif
  </form>
@endforeach
