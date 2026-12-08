{{-- Dialog konfirmasi keluar. Pemicu: data-bs-toggle="modal" data-bs-target="#modal-keluar" --}}
@if(Route::has('logout'))
<div class="modal modal-blur fade" id="modal-keluar" tabindex="-1" aria-labelledby="modal-keluar-judul" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-body text-center py-4">
        <span class="logout-modal-icon"><i class="ti ti-logout" aria-hidden="true"></i></span>
        <h3 class="mb-1" id="modal-keluar-judul">Keluar dari akun?</h3>
        <div class="text-secondary">Sesi Anda akan diakhiri dan Anda perlu masuk lagi untuk melanjutkan.</div>
      </div>
      <div class="modal-footer">
        <form method="POST" action="{{ route('logout') }}" class="w-100">
          @csrf
          <div class="row g-2">
            <div class="col"><button type="button" class="btn w-100" data-bs-dismiss="modal">Batal</button></div>
            <div class="col"><button type="submit" class="btn btn-primary w-100">Ya, keluar</button></div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endif
