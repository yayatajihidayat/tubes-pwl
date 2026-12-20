@extends('template.main')

@section('content')
<h4 class="mb-3">Form Ubah Buku</h4>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="/buku/update/{{ $buku->kd_buku }}">
    @csrf
    @method('PUT')
    <div class="form-group">
        <label>Kode Buku</label>
        <input type="text" class="form-control" value="{{ $buku->kd_buku }}" readonly>
    </div>
    <div class="form-group">
        <label>Judul Buku</label>
        <input type="text" name="judul_buku" class="form-control"
               value="{{ old('judul_buku', $buku->judul_buku) }}" required>
    </div>
    <div class="form-group">
        <label>Tahun Terbit</label>
        <input type="number" name="tahun_terbit" class="form-control" min="1900" max="2100"
               value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" required>
    </div>
    <div class="form-group">
        <label>Kategori</label>
        <select name="kd_kategori" class="form-control" required>
            @foreach ($daftarKategori as $kat)
                <option value="{{ $kat->kd_kategori }}"
                    {{ old('kd_kategori', $buku->kd_kategori) == $kat->kd_kategori ? 'selected' : '' }}>
                    {{ $kat->kd_kategori }} - {{ $kat->nama_kategori }}
                </option>
            @endforeach
        </select>
    </div>
    <a href="/buku" class="btn btn-secondary">Kembali</a>
    <button type="submit" class="btn btn-warning">Update</button>
</form>
@endsection
