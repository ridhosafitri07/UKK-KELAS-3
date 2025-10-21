<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\Item;
use Illuminate\Http\Request;

class PengaduanController extends Controller
{
    // GET /api/pengaduan → ambil data berdasarkan user atau semua (untuk petugas)
    public function index(Request $request)
    {
        $query = Pengaduan::with(['user', 'petugas', 'item']);
        
        // Filter by user if provided (untuk user melihat history)
        if ($request->has('id_user')) {
            $query->where('id_user', $request->id_user);
        }
        
        $pengaduan = $query->orderBy('created_at', 'desc')->get();
        
        return response()->json($pengaduan, 200);
    }

    // POST /api/pengaduan → buat pengaduan dari item (HANYA UNTUK PETUGAS/ADMIN)
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'id_item' => 'required|exists:items,id',
                'id_petugas' => 'nullable|exists:petugas,id_petugas',
                'nama_pengaduan' => 'sometimes|string|max:200',
                'deskripsi' => 'sometimes|string',
                'lokasi' => 'sometimes|string|max:200',
                'status' => 'sometimes|in:Diajukan,Disetujui,Ditolak,Diproses,Selesai',
            ]);

            // Ambil data item
            $item = Item::findOrFail($validated['id_item']);
            
            // Buat pengaduan dari item
            $pengaduanData = [
                'nama_pengaduan' => $validated['nama_pengaduan'] ?? $item->nama_item,
                'deskripsi' => $validated['deskripsi'] ?? $item->deskripsi,
                'lokasi' => $validated['lokasi'] ?? $item->lokasi,
                'id_user' => $item->user_id,
                'id_item' => $item->id,
                'id_petugas' => $validated['id_petugas'] ?? null,
                'status' => $validated['status'] ?? 'Diajukan',
                'tgl_pengajuan' => now()->format('Y-m-d'),
            ];

            $pengaduan = Pengaduan::create($pengaduanData);

            return response()->json([
                'success' => true,
                'message' => 'Pengaduan berhasil dibuat dari item', 
                'data' => $pengaduan->load(['user', 'petugas', 'item'])
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak valid',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat pengaduan: ' . $e->getMessage()
            ], 500);
        }
    }

    // GET /api/pengaduan/{id} → detail pengaduan
    public function show($id)
    {
        $pengaduan = Pengaduan::with(['user', 'petugas', 'item'])->find($id);
        if (!$pengaduan) {
            return response()->json(['message' => 'Pengaduan tidak ditemukan'], 404);
        }
        return response()->json($pengaduan, 200);
    }

    // PUT /api/pengaduan/{id} → update pengaduan (UNTUK PETUGAS)
    public function update(Request $request, $id)
    {
        $pengaduan = Pengaduan::find($id);
        if (!$pengaduan) {
            return response()->json(['message' => 'Pengaduan tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'status' => 'sometimes|in:Diajukan,Disetujui,Ditolak,Diproses,Selesai',
            'id_petugas' => 'sometimes|exists:petugas,id_petugas',
            'saran_petugas' => 'sometimes|string',
            'tgl_selesai' => 'sometimes|date',
        ]);

        $pengaduan->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Pengaduan berhasil diperbarui', 
            'data' => $pengaduan->load(['user', 'petugas', 'item'])
        ], 200);
    }

    // DELETE /api/pengaduan/{id} → hapus pengaduan (UNTUK ADMIN)
    public function destroy($id)
    {
        $pengaduan = Pengaduan::find($id);
        if (!$pengaduan) {
            return response()->json(['message' => 'Pengaduan tidak ditemukan'], 404);
        }

        $pengaduan->delete();
        return response()->json([
            'success' => true, 
            'message' => 'Pengaduan berhasil dihapus'
        ], 200);
    }

    // GET /api/items-available → items yang belum jadi pengaduan (UNTUK PETUGAS)
    public function getAvailableItems()
    {
        $items = Item::with('user')
            ->whereDoesntHave('pengaduan')
            ->orderBy('created_at', 'desc')
            ->get();
            
        return response()->json($items, 200);
    }
}