@extends('template.main')

@section('content')
<h4 class="mb-3">Form Tambah Buku</h4>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="/buku/store">
    @csrf
    <div class="form-group">
        <label>Kode Buku</label>
        <input type="text" name="kd_buku" class="form-control" maxlength="10"
               placeholder="Contoh: BK01" value="{{ old('kd_buku') }}" required>
    </div>
    <div class="form-group">
        <label>Judul Buku</label>
        <input type="text" name="judul_buku" class="form-control"
               placeholder="Masukkan judul buku" value="{{ old('judul_buku') }}" required>
    </div>
    <div class="form-group">
        <label>Tahun Terbit</label>
        <input type="number" name="tahun_terbit" class="form-control" min="1900" max="2100"
               placeholder="Contoh: 2025" value="{{ old('tahun_terbit') }}" required>
    </div>
    <div class="form-group">
        <label>Kategori</label>
        <select name="kd_kategori" class="form-control" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach ($daftarKategori as $kat)
                <option value="{{ $kat->kd_kategori }}"
                    {{ old('kd_kategori') == $kat->kd_kategori ? 'selected' : '' }}>
                    {{ $kat->kd_kategori }} - {{ $kat->nama_kategori }}
                </option>
            @endforeach
        </select>
    </div>
    <a href="/buku" class="btn btn-secondary">Kembali</a>
    <button type="submit" class="btn bg-teal">Simpan</button>
</form>
@endsection
