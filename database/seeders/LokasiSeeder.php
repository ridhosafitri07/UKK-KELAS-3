<?php
// database/seeders/LokasiSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LokasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $lokasi = [
            ['nama_lokasi' => 'Ruang Kelas 1A'],
            ['nama_lokasi' => 'Ruang Kelas 1B'],
            ['nama_lokasi' => 'Ruang Kelas 2A'],
            ['nama_lokasi' => 'Ruang Kelas 2B'],
            ['nama_lokasi' => 'Ruang Kelas 3A'],
            ['nama_lokasi' => 'Ruang Kelas 3B'],
            ['nama_lokasi' => 'Lab Komputer'],
            ['nama_lokasi' => 'Lab IPA'],
            ['nama_lokasi' => 'Lab Bahasa'],
            ['nama_lokasi' => 'Perpustakaan'],
            ['nama_lokasi' => 'Ruang Guru'],
            ['nama_lokasi' => 'Ruang Kepala Sekolah'],
            ['nama_lokasi' => 'Ruang TU'],
            ['nama_lokasi' => 'Mushola'],
            ['nama_lokasi' => 'Kantin'],
            ['nama_lokasi' => 'Toilet Putra'],
            ['nama_lokasi' => 'Toilet Putri'],
            ['nama_lokasi' => 'Lapangan Olahraga'],
            ['nama_lokasi' => 'Parkiran Motor'],
            ['nama_lokasi' => 'Parkiran Mobil'],
            ['nama_lokasi' => 'Aula'],
            ['nama_lokasi' => 'Ruang OSIS'],
            ['nama_lokasi' => 'Ruang UKS'],
            ['nama_lokasi' => 'Gudang'],
        ];

        foreach ($lokasi as $item) {
            DB::table('lokasi')->insert([
                'nama_lokasi' => $item['nama_lokasi'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}