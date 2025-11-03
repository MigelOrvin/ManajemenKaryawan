@extends('layouts.app')
@section('title','Import Excel')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h2 class="card-title h3 mb-0">Import Kehadiran</h2>
    <small class="text-muted">Format: .xlsx / .xls</small>
  </div>

  <div class="card-body">
    @if ($errors->any())
      <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif
    @if (session('status'))
      <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <form id="upload-form" method="POST" action="{{ route('import.store') }}" enctype="multipart/form-data">
      @csrf

      {{-- LABEL memicu file picker --}}
      <label id="dropzone" for="file-input"
             class="border border-dashed rounded-3 p-5 text-center mb-3 w-100"
             style="border-color:rgba(255,255,255,.2); cursor:pointer">
        <div class="mb-2">🗂️</div>
        <div class="h5 mb-1">Drag & drop file Excel ke sini</div>
        <div class="text-muted mb-2">atau klik untuk memilih file</div>
        <div id="file-name" class="small text-muted"></div>
      </label>

      {{-- input boleh disembunyikan total, label tetap bisa memicu --}}
      <input id="file-input" type="file" name="file" accept=".xlsx,.xls" class="d-none" required>

      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">Upload & Import</button>
        <label for="file-input" class="btn btn-secondary mb-0">Pilih File</label>
      </div>
    </form>
  </div>
</div>

<script>
  const dz = document.getElementById('dropzone');
  const fi = document.getElementById('file-input');
  const fn = document.getElementById('file-name');

  function setName(){
    fn.textContent = fi.files.length ? fi.files[0].name : '';
  }
  fi.addEventListener('change', setName);

  // efek highlight saat drag
  ['dragenter','dragover'].forEach(ev=>dz.addEventListener(ev, e=>{
    e.preventDefault(); e.stopPropagation();
    dz.classList.add('bg-dark','bg-opacity-25');
  }));
  ['dragleave','drop'].forEach(ev=>dz.addEventListener(ev, e=>{
    e.preventDefault(); e.stopPropagation();
    dz.classList.remove('bg-dark','bg-opacity-25');
  }));

  // handle drop dengan DataTransfer (kompatibel lintas browser)
  dz.addEventListener('drop', e=>{
    const f = e.dataTransfer.files?.[0]; if(!f) return;
    if (!/\.(xlsx|xls)$/i.test(f.name)) { alert('File harus .xlsx/.xls'); return; }
    const dt = new DataTransfer();
    dt.items.add(f);
    fi.files = dt.files;
    setName();
  });
</script>
@endsection
