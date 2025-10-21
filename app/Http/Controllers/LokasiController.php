<?php

namespace App\Http\Controllers;

use App\Models\Lokasi;
use Illuminate\Http\Request;

class LokasiController extends Controller
{
    // GET /api/lokasi → ambil semua data
    public function index()
    {
        return response()->json(Lokasi::all(), 200);
    }

    // GET /api/lokasi/{id} → detail lokasi
    public function show($id)
    {
        $lokasi = Lokasi::find($id);
        if (!$lokasi) {
            return response()->json(['message' => 'Lokasi tidak ditemukan'], 404);
        }
        return response()->json($lokasi, 200);
    }

    // POST /api/lokasi → tambah lokasi baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_lokasi' => 'required|string|max:200',
        ]);

        $lokasi = Lokasi::create([
            'nama_lokasi' => $request->nama_lokasi,
        ]);

        return response()->json(['message' => 'Lokasi berhasil ditambahkan', 'data' => $lokasi], 201);
    }

    // PUT /api/lokasi/{id} → update lokasi
    public function update(Request $request, $id)
    {
        $lokasi = Lokasi::find($id);
        if (!$lokasi) {
            return response()->json(['message' => 'Lokasi tidak ditemukan'], 404);
        }

        $lokasi->update([
            'nama_lokasi' => $request->nama_lokasi ?? $lokasi->nama_lokasi,
        ]);

        return response()->json(['message' => 'Lokasi berhasil diperbarui', 'data' => $lokasi], 200);
    }

    // DELETE /api/lokasi/{id} → hapus lokasi
    public function destroy($id)
    {
        $lokasi = Lokasi::find($id);
        if (!$lokasi) {
            return response()->json(['message' => 'Lokasi tidak ditemukan'], 404);
        }

        $lokasi->delete();
        return response()->json(['message' => 'Lokasi berhasil dihapus'], 200);
    }
}
