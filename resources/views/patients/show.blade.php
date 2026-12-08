@extends('layouts.app')
@section('title', $patient->nama)

@section('content')
<x-page-header :title="$patient->nama" :subtitle="'No. RM '.$patient->no_rm">
  <a href="{{ route('patients.index') }}" class="btn">Kembali</a>
  @role('admin')
    <a href="{{ route('patients.edit', $patient) }}" class="btn btn-primary">
      <i class="ti ti-pencil me-1"></i>Ubah
    </a>
  @endrole
</x-page-header>

<div class="card mb-3">
  <div class="card-body">
    <div class="d-flex align-items-center gap-3 flex-wrap">
      <div class="flex-fill">
        <x-avatar-name :name="$patient->nama" :sub="$patient->jenis_kelamin_label.' · '.$patient->umur.' tahun'" size="lg" />
      </div>
      <div class="d-flex flex-wrap gap-2">
        <span class="badge bg-teal-lt">{{ $patient->no_rm }}</span>
        @if($patient->user)
          <span class="badge bg-green-lt"><i class="ti ti-check me-1"></i>Akun terhubung</span>
        @else
          <span class="badge bg-secondary-lt">Belum punya akun</span>
        @endif
      </div>
      <div class="text-secondary small text-end">
        Total kunjungan
        <div class="h2 text-body mb-0">{{ $patient->visits()->dapatDilihat(auth()->user())->count() }}</div>
      </div>
    </div>
  </div>
</div>

<div class="row row-cards">
  <div class="col-lg-8">
    <div class="card mb-3">
      <div class="card-header"><h3 class="card-title">Data pasien</h3></div>
      <div class="card-body">
        <div class="datagrid">
          <div class="datagrid-item">
            <div class="datagrid-title">NIK</div>
            <div class="datagrid-content">{{ $patient->nik ?: '-' }}</div>
          </div>
          <div class="datagrid-item">
            <div class="datagrid-title">Jenis kelamin</div>
            <div class="datagrid-content">{{ $patient->jenis_kelamin_label }}</div>
          </div>
          <div class="datagrid-item">
            <div class="datagrid-title">Tanggal lahir</div>
            <div class="datagrid-content">
              {{ $patient->tanggal_lahir->locale('id')->translatedFormat('j F Y') }} ({{ $patient->umur }} tahun)
            </div>
          </div>
          <div class="datagrid-item">
            <div class="datagrid-title">No. HP</div>
            <div class="datagrid-content">{{ $patient->no_hp ?: '-' }}</div>
          </div>
          <div class="datagrid-item">
            <div class="datagrid-title">Akun login</div>
            <div class="datagrid-content">{{ $patient->user?->email ?? 'Belum dihubungkan' }}</div>
          </div>
          <div class="datagrid-item">
            <div class="datagrid-title">Terdaftar sejak</div>
            <div class="datagrid-content">{{ $patient->created_at->locale('id')->translatedFormat('j F Y') }}</div>
          </div>
          <div class="datagrid-item" style="grid-column: 1 / -1">
            <div class="datagrid-title">Alamat</div>
            <div class="datagrid-content">{{ $patient->alamat ?: '-' }}</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Riwayat kunjungan</h3></div>
      @if($visits->isEmpty())
        <div class="card-body">
          <x-empty-state text="Belum ada riwayat kunjungan" icon="clipboard-list" />
        </div>
      @else
        <div class="row-list is-flush">
          @foreach($visits as $v)
            @php
              $bisaLihat = $v->dapatDilihatOleh(auth()->user());
              $tgl = $v->tanggal->locale('id');
            @endphp
            <div class="row-item is-mini cols-side is-{{ $v->status }}">
              <span class="date-chip {{ in_array($v->status, ['menunggu', 'diperiksa']) ? '' : 'is-past' }}">
                <span class="date-chip-m">{{ $tgl->translatedFormat('M') }}</span>
                <span class="date-chip-d">{{ $tgl->translatedFormat('j') }}</span>
              </span>
              <div class="ri-info">
                <div class="ri-doctor">{{ $v->doctor->nama }}</div>
                <div class="ri-note">{{ $v->medicalRecord ? \Illuminate\Support\Str::limit($v->medicalRecord->diagnosa, 40) : $tgl->translatedFormat('Y') }}</div>
              </div>
              <div class="text-end">
                <x-status-badge :status="$v->status" />
                @if($bisaLihat)
                  <div class="mt-1"><a href="{{ route('visits.show', $v) }}" class="small">Detail</a></div>
                @endif
              </div>
            </div>
          @endforeach
        </div>
      @endif
    </div>
  </div>
</div>
@endsection
