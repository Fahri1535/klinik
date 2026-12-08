@extends('layouts.app')
@section('title', 'Notifikasi')

@section('content')
<x-page-header title="Notifikasi" subtitle="Kabar terbaru seputar akun, kunjungan, dan layanan Anda." icon="bell" label="Akun">
  @if($belum)
    <form method="POST" action="{{ route('notifications.baca-semua') }}">@csrf
      <button type="submit" class="btn btn-primary"><i class="ti ti-checks me-1"></i>Tandai semua dibaca</button>
    </form>
  @endif
</x-page-header>

<div class="row row-cards mb-3">
  <div class="col-sm-6"><x-mini-stat label="Belum Dibaca" :value="$belum" icon="bell-ringing" tone="blue" /></div>
  <div class="col-sm-6"><x-mini-stat label="Total Notifikasi" :value="$total" icon="bell" /></div>
</div>

<div class="card">
  <div class="card-body border-bottom py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
    <div class="btn-group notif-tabs" role="group" aria-label="Filter notifikasi">
      <a href="{{ route('notifications.index') }}" class="btn btn-sm {{ ! $hanyaBelum ? 'active' : '' }}">Semua</a>
      <a href="{{ route('notifications.index', ['tampil' => 'belum']) }}" class="btn btn-sm {{ $hanyaBelum ? 'active' : '' }}">Belum dibaca
        @if($belum)
          <span class="notif-tab-count">{{ $belum }}</span>
        @endif
      </a>
    </div>
    @if($total > $belum)
      <form method="POST" action="{{ route('notifications.hapus-dibaca') }}">@csrf @method('DELETE')
        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="ti ti-trash me-1"></i>Hapus yang sudah dibaca</button>
      </form>
    @endif
  </div>

  @if($items->count())
    <div class="notif-page-list">
      @foreach($items as $n)
        @include('partials.notif-item', ['n' => $n, 'hapus' => true])
      @endforeach
    </div>
  @else
    <div class="card-body"><x-empty-state :text="$hanyaBelum ? 'Tidak ada notifikasi yang belum dibaca' : 'Belum ada notifikasi'" icon="bell-check" /></div>
  @endif

  @if($items->total() > 0)
    <div class="card-footer d-flex flex-wrap align-items-center justify-content-between gap-2">
      <div class="text-secondary small">Menampilkan {{ $items->firstItem() }}-{{ $items->lastItem() }} dari {{ $items->total() }} notifikasi</div>
      @if($items->hasPages())<div>{{ $items->links() }}</div>@endif
    </div>
  @endif
</div>
@endsection
