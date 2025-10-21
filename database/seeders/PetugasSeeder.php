<?php
// database/seeders/PetugasSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PetugasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $petugas = [
            [
                'nama' => 'John Doe',
                'gender' => 'L',
                'telp' => '081234567890',
            ],
            [
                'nama' => 'Jane Smith',
                'gender' => 'P',
                'telp' => '081234567891',
            ],
            [
                'nama' => 'Mike Wilson',
                'gender' => 'L',
                'telp' => '081234567892',
            ],
            [
                'nama' => 'Sarah Johnson',
                'gender' => 'P',
                'telp' => '081234567893',
            ],
            [
                'nama' => 'Tom Brown',
                'gender' => 'L',
                'telp' => '081234567894',
            ],
        ];

        foreach ($petugas as $item) {
            DB::table('petugas')->insert([
                'nama' => $item['nama'],
                'gender' => $item['gender'],
                'telp' => $item['telp'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}