@extends('layouts.app')
@section('title', 'Tentang Aplikasi')

@section('content')
@php
  $fitur = [
    ['users',          'teal',  'Data Pasien',        'Pencatatan identitas pasien lengkap dengan nomor rekam medis otomatis, pencarian, dan riwayat kunjungan.'],
    ['stethoscope',    'blue',  'Dokter & Jadwal',    'Daftar dokter beserta spesialisasi dan jadwal praktik per hari, lengkap dengan kuota pasien.'],
    ['clipboard-list', 'amber', 'Kunjungan & Antrian','Pendaftaran kunjungan online dengan nomor antrian otomatis dan status menunggu, diperiksa, selesai, atau batal.'],
    ['file-text',      'green', 'Rekam Medis',        'Diagnosa, tindakan, dan resep obat tercatat rapi per kunjungan, dapat dilihat kembali kapan saja.'],
    ['pill',           'amber', 'Data Obat',          'Pengelolaan obat dan stok, dengan penanda otomatis untuk obat yang hampir habis.'],
    ['shield-lock',    'purple','User & Role',        'Pengelolaan akun dan hak akses sehingga setiap pengguna hanya melihat menu yang menjadi haknya.'],
  ];
  $role = [
    ['shield-check', 'Admin',  'Mengelola seluruh data klinik', ['Mengelola akun dan role pengguna', 'CRUD pasien, dokter, jadwal, dan obat', 'Mengelola data kunjungan', 'Melihat rekam medis']],
    ['stethoscope',  'Dokter', 'Melayani pemeriksaan pasien',   ['Melihat antrian pasien hari ini', 'Mengubah status kunjungan', 'Mengisi rekam medis dan resep', 'Melihat data pasien, jadwal, dan obat']],
    ['user-heart',   'Pasien', 'Mengakses layanan sendiri',    ['Mendaftar kunjungan secara online', 'Melihat riwayat kunjungan sendiri', 'Membaca rekam medis milik sendiri', 'Mengubah profil dan data diri']],
  ];
  $teknologi = [
    ['brand-laravel', 'Laravel',            'Framework PHP'],
    ['database',      'MySQL',              'Basis data'],
    ['template',      'Blade',              'Template tampilan'],
    ['brand-bootstrap','Tabler (Bootstrap 5)','Kerangka antarmuka'],
    ['lock-access',   'Spatie Permission',  'Role & hak akses'],
    ['icons',         'Tabler Icons',       'Set ikon'],
  ];
@endphp

<x-page-header title="Tentang Aplikasi" subtitle="Mengenal Klinik Sehat: apa fungsinya, siapa yang memakainya, dan siapa yang membuatnya." icon="info-circle" label="Akun" />

{{-- Pengantar + Pengembang --}}
<div class="row row-cards mb-4">
  <div class="col-lg-8">
    <div class="card about-intro h-100">
      <div class="card-body">
        <div class="about-head">
          <div class="about-logo"><i class="ti ti-heartbeat"></i></div>
          <div class="about-head-text">
            <h3 class="about-title">Klinik Sehat</h3>
            <div class="about-tagline">Sistem Informasi Klinik berbasis web</div>
          </div>
          <span class="about-chip"><i class="ti ti-school"></i>UAS Web Programming 2</span>
        </div>
        <p>
          Klinik Sehat adalah aplikasi web yang membantu klinik mengelola layanan sehari-hari dalam satu tempat:
          mulai dari pendaftaran dan antrian pasien, jadwal praktik dokter, pencatatan rekam medis dan resep,
          hingga pengelolaan stok obat. Data tersimpan terpusat di basis data sehingga mudah dicari, dirapikan,
          dan ditelusuri kembali.
        </p>
        <p>
          Aplikasi ini memakai pembagian peran (<em>role-based access control</em>) untuk tiga jenis pengguna:
          admin, dokter, dan pasien. Setiap peran mendapat menu dan hak akses berbeda, sehingga data tetap aman
          dan tampilan tetap sederhana bagi masing-masing pengguna.
        </p>
        <div class="about-facts">
          <div class="about-fact"><i class="ti ti-world"></i><div><span>Jenis</span><strong>Aplikasi web</strong></div></div>
          <div class="about-fact"><i class="ti ti-users-group"></i><div><span>Pengguna</span><strong>3 role</strong></div></div>
          <div class="about-fact"><i class="ti ti-layout-grid"></i><div><span>Modul</span><strong>6 fitur utama</strong></div></div>
          <div class="about-fact"><i class="ti ti-device-mobile"></i><div><span>Tampilan</span><strong>Responsif HP</strong></div></div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="dev-card h-100">
      <svg class="dev-ecg" viewBox="0 0 640 120" aria-hidden="true">
        <path d="M0 78 H150 L170 78 L182 62 L196 78 H250 L262 90 L284 14 L308 106 L322 66 L334 78 H420 C440 48 470 48 490 78 H640"/>
      </svg>
      <span class="dev-badge">Pengembang</span>
      <div class="dev-avatar">MF</div>
      <h3 class="dev-name">Mohamad Fahri Akbar</h3>
      <div class="dev-meta">
        <div class="dev-row"><i class="ti ti-id"></i><span>NIM</span><strong>231011403048</strong></div>
        <div class="dev-row"><i class="ti ti-school"></i><span>Kelas</span><strong>07TPLP005</strong></div>
        <div class="dev-row"><i class="ti ti-book-2"></i><span>Mata kuliah</span><strong>Web Programming 2</strong></div>
      </div>
      <p class="dev-note">Dirancang dan dibuat sebagai Project Akhir (UAS) Web Programming 2.</p>
    </div>
  </div>
</div>

{{-- Fitur --}}
<div class="quick-title-bar">Fitur utama</div>
<div class="row row-cards mb-4">
  @foreach($fitur as [$ikon, $tone, $judul, $desc])
    <div class="col-md-6 col-xl-4">
      <div class="feature-card tone-{{ $tone }}">
        <span class="stat-icon tone-{{ $tone }}"><i class="ti ti-{{ $ikon }}"></i></span>
        <div>
          <div class="feature-title">{{ $judul }}</div>
          <div class="feature-desc">{{ $desc }}</div>
        </div>
      </div>
    </div>
  @endforeach
</div>

{{-- Role --}}
<div class="quick-title-bar">Hak akses per peran</div>
<div class="row row-cards mb-4">
  @foreach($role as [$ikon, $nama, $ringkas, $daftar])
    <div class="col-lg-4">
      <div class="card role-card h-100">
        <div class="card-body">
          <div class="role-head">
            <span class="role-icon"><i class="ti ti-{{ $ikon }}"></i></span>
            <div>
              <div class="role-name">{{ $nama }}</div>
              <div class="role-sub">{{ $ringkas }}</div>
            </div>
          </div>
          <ul class="role-list">
            @foreach($daftar as $butir)
              <li><i class="ti ti-circle-check"></i>{{ $butir }}</li>
            @endforeach
          </ul>
        </div>
      </div>
    </div>
  @endforeach
</div>

{{-- Teknologi --}}
<div class="quick-title-bar">Dibangun dengan</div>
<div class="tech-grid mb-4">
  @foreach($teknologi as [$ikon, $nama, $ket])
    <div class="tech-chip">
      <i class="ti ti-{{ $ikon }}"></i>
      <div><strong>{{ $nama }}</strong><span>{{ $ket }}</span></div>
    </div>
  @endforeach
</div>

@endsection
