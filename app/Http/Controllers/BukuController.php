<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    // READ: tampilkan buku + nama kategori (JOIN)
    public function index()
    {
        $title = 'Data Buku';
        $menu  = 'buku';
        $daftarBuku = Buku::join('kategori', 'buku.kd_kategori', '=', 'kategori.kd_kategori')
            ->select('buku.*', 'kategori.nama_kategori')
            ->orderByDesc('buku.created_at')
            ->get();

        return view('buku.index', compact('title', 'menu', 'daftarBuku'));
    }

    // Form tambah buku
    public function create()
    {
        $title = 'Tambah Data Buku';
        $menu  = 'buku';
        $daftarKategori = Kategori::orderBy('kd_kategori')->get();

        return view('buku.create', compact('title', 'menu', 'daftarKategori'));
    }

    // CREATE: simpan data buku baru
    public function store(Request $request)
    {
        $request->validate([
            'kd_buku'      => 'required|max:10|unique:buku,kd_buku',
            'judul_buku'   => 'required|max:200',
            'tahun_terbit' => 'required|digits:4|integer',
            'kd_kategori'  => 'required|exists:kategori,kd_kategori',
        ]);

        Buku::insert([
            'kd_buku'      => strtoupper($request->kd_buku),
            'judul_buku'   => $request->judul_buku,
            'tahun_terbit' => $request->tahun_terbit,
            'kd_kategori'  => $request->kd_kategori,
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        return redirect('/buku')->with('success', 'Data buku berhasil ditambahkan.');
    }

    // Form ubah buku
    public function edit(string $id)
    {
        $title = 'Ubah Data Buku';
        $menu  = 'buku';
        $buku = Buku::findOrFail($id);
        $daftarKategori = Kategori::orderBy('kd_kategori')->get();

        return view('buku.edit', compact('title', 'menu', 'buku', 'daftarKategori'));
    }

    // UPDATE: simpan perubahan data buku
    public function update(Request $request, string $id)
    {
        $request->validate([
            'judul_buku'   => 'required|max:200',
            'tahun_terbit' => 'required|digits:4|integer',
            'kd_kategori'  => 'required|exists:kategori,kd_kategori',
        ]);

        Buku::where('kd_buku', $id)->update([
            'judul_buku'   => $request->judul_buku,
            'tahun_terbit' => $request->tahun_terbit,
            'kd_kategori'  => $request->kd_kategori,
            'updated_at'   => now(),
        ]);

        return redirect('/buku')->with('success', 'Data buku berhasil diperbarui.');
    }

    // DELETE: hapus data buku
    public function destroy(string $id)
    {
        Buku::findOrFail($id)->delete();

        return redirect('/buku')->with('success', 'Data buku berhasil dihapus.');
    }
}
