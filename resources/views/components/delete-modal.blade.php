{{-- Pakai: <x-delete-modal :id="'hapus-'.$p->id" :action="route('patients.destroy', $p)" :name="$p->nama" />
     Tombol pemicu: data-bs-toggle="modal" data-bs-target="#hapus-{{ $p->id }}" --}}
@props([
  'id', 'action', 'name' => 'Data ini',
  'title' => 'Yakin hapus?', 'note' => 'Data akan dihapus permanen dan tidak bisa dikembalikan.',
  'confirm' => 'Ya, hapus', 'cancel' => 'Batal', 'icon' => 'trash', 'nameIcon' => 'file-x',
  'method' => 'DELETE', 'fields' => [],
])
<div class="modal modal-blur fade delete-modal" id="{{ $id }}" tabindex="-1" aria-labelledby="{{ $id }}-judul" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-body text-center">
        <span class="delete-modal-icon"><i class="ti ti-{{ $icon }}" aria-hidden="true"></i></span>
        <h3 class="delete-modal-title" id="{{ $id }}-judul">{{ $title }}</h3>
        <div class="delete-modal-name"><i class="ti ti-{{ $nameIcon }}" aria-hidden="true"></i><span>{{ $name }}</span></div>
        <p class="delete-modal-note">{{ $note }}</p>
      </div>
      <div class="modal-footer">
        <form method="POST" action="{{ $action }}" class="w-100">
          @csrf
          @method($method)
          @foreach($fields as $k => $v)<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endforeach
          <div class="row g-2">
            <div class="col"><button type="button" class="btn w-100" data-bs-dismiss="modal">{{ $cancel }}</button></div>
            <div class="col"><button type="submit" class="btn btn-danger w-100"><i class="ti ti-{{ $icon }} me-1" aria-hidden="true"></i>{{ $confirm }}</button></div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
