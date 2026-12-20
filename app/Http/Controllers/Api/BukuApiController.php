<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

class BukuApiController extends Controller
{
    // GET /api/buku : tampil semua data
    public function index()
    {
        $buku = Buku::join('kategori', 'buku.kd_kategori', '=', 'kategori.kd_kategori')
            ->select('buku.*', 'kategori.nama_kategori')
            ->orderByDesc('buku.created_at')
            ->get();

        return response()->json([
            'status'  => true,
            'message' => 'Daftar data buku berhasil diambil.',
            'total'   => $buku->count(),
            'data'    => $buku,
        ], Response::HTTP_OK);
    }

    // POST /api/buku : tambah data
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kd_buku'      => ['required', 'max:10', 'unique:buku,kd_buku'],
            'judul_buku'   => ['required', 'max:200'],
            'tahun_terbit' => ['required', 'digits:4', 'integer'],
            'kd_kategori'  => ['required', 'exists:kategori,kd_kategori'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validasi gagal.',
                'errors'  => $validator->errors(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        try {
            $data = $validator->validated();
            $data['kd_buku'] = strtoupper($data['kd_buku']);
            $buku = Buku::create($data);

            return response()->json([
                'status'  => true,
                'message' => 'Data buku berhasil disimpan.',
                'data'    => $buku,
            ], Response::HTTP_CREATED);
        } catch (QueryException $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Gagal menyimpan data: ' . $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    // PUT /api/buku/update/{id} : ubah data
    public function update(Request $request, string $id)
    {
        $buku = Buku::find($id);

        if (!$buku) {
            return response()->json([
                'status'  => false,
                'message' => 'Data buku tidak ditemukan.',
            ], Response::HTTP_NOT_FOUND);
        }

        $validator = Validator::make($request->all(), [
            'judul_buku'   => ['sometimes', 'required', 'max:200'],
            'tahun_terbit' => ['sometimes', 'required', 'digits:4', 'integer'],
            'kd_kategori'  => ['sometimes', 'required', 'exists:kategori,kd_kategori'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validasi gagal.',
                'errors'  => $validator->errors(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $buku->update($validator->validated());

        return response()->json([
            'status'  => true,
            'message' => 'Data buku berhasil diperbarui.',
            'data'    => $buku->fresh(),
        ], Response::HTTP_OK);
    }

    // DELETE /api/buku/destroy/{id} : hapus data
    public function destroy(string $id)
    {
        $buku = Buku::find($id);

        if (!$buku) {
            return response()->json([
                'status'  => false,
                'message' => 'Data buku tidak ditemukan.',
            ], Response::HTTP_NOT_FOUND);
        }

        $buku->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Data buku berhasil dihapus.',
        ], Response::HTTP_OK);
    }
}
