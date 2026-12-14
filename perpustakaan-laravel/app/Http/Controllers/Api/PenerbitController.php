<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Penerbit;
use Illuminate\Http\Request;

class PenerbitController extends Controller
{
    // GET: Menampilkan semua data penerbit
    public function index()
    {
        $penerbits = Penerbit::all();

        return response()->json([
            'success' => true,
            'message' => 'Data penerbit berhasil ditampilkan.',
            'data' => $penerbits
        ], 200);
    }

    // POST: Menambahkan data penerbit
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_penerbit' => 'required|string|max:100',
            'kontak_sales' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'wilayah_asal' => 'nullable|string|max:100',
        ]);

        $penerbit = Penerbit::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data penerbit berhasil ditambahkan.',
            'data' => $penerbit
        ], 201);
    }

    // GET: Menampilkan detail penerbit
    public function show(string $id)
    {
        $penerbit = Penerbit::find($id);

        if (!$penerbit) {
            return response()->json([
                'success' => false,
                'message' => 'Data penerbit tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail penerbit berhasil ditampilkan.',
            'data' => $penerbit
        ], 200);
    }

    // PUT/PATCH: Memperbarui data penerbit
    public function update(Request $request, string $id)
    {
        $penerbit = Penerbit::find($id);

        if (!$penerbit) {
            return response()->json([
                'success' => false,
                'message' => 'Data penerbit tidak ditemukan.'
            ], 404);
        }

        $validated = $request->validate([
            'nama_penerbit' => 'sometimes|required|string|max:100',
            'kontak_sales' => 'sometimes|nullable|string|max:20',
            'alamat' => 'sometimes|nullable|string',
            'wilayah_asal' => 'sometimes|nullable|string|max:100',
        ]);

        $penerbit->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data penerbit berhasil diperbarui.',
            'data' => $penerbit
        ], 200);
    }

    // DELETE: Menghapus data penerbit
    public function destroy(string $id)
    {
        $penerbit = Penerbit::find($id);

        if (!$penerbit) {
            return response()->json([
                'success' => false,
                'message' => 'Data penerbit tidak ditemukan.'
            ], 404);
        }

        $penerbit->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data penerbit berhasil dihapus.'
        ], 200);
    }
}