@extends('template.main')

@section('content')
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
@endif

<a href="/buku/create" class="btn bg-teal mb-3">
    <i class="fas fa-plus"></i> Tambah Buku
</a>

<table id="tabelBuku" class="table table-bordered table-striped table-hover">
    <thead>
        <tr>
            <th>Kode Buku</th>
            <th>Judul Buku</th>
            <th>Tahun Terbit</th>
            <th>Kategori</th>
            <th width="145">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($daftarBuku as $item)
        <tr>
            <td><span class="badge badge-secondary">{{ $item->kd_buku }}</span></td>
            <td>{{ $item->judul_buku }}</td>
            <td>{{ $item->tahun_terbit }}</td>
            <td><span class="badge badge-info">{{ $item->nama_kategori }}</span></td>
            <td>
                <a href="/buku/edit/{{ $item->kd_buku }}" class="btn btn-sm btn-warning">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <form action="/buku/destroy/{{ $item->kd_buku }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Yakin ingin menghapus data buku ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection

@section('javascript')
<script>
    $(function () {
        $('#tabelBuku').DataTable({ responsive: true, autoWidth: false });
    });
</script>
@endsection
